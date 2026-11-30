<?php

namespace Tests\Feature;

use App\Models\ETicket;
use App\Services\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase, TestHelpers;

    private const KEY = 'SB-Mid-server-test';

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.midtrans.server_key' => self::KEY]);
    }

    private function paymentFor($order, ?string $midtransId = null)
    {
        return $order->payments()->create([
            'midtrans_order_id' => $midtransId ?? $order->order_code.'-1',
            'gross_amount' => $order->total_amount,
            'transaction_status' => 'pending',
        ]);
    }

    private function midtransStatus(string $transactionStatus, string $amount = '50000.00', ?string $fraud = null): object
    {
        return (object) [
            'transaction_status' => $transactionStatus, 'fraud_status' => $fraud, 'gross_amount' => $amount,
            'payment_type' => 'bank_transfer', 'transaction_id' => 'trx-123',
        ];
    }

    public function test_settlement_menandai_lunas_dan_menerbitkan_satu_eticket(): void
    {
        $order = $this->orderFor($this->customer(), 50000);
        $payment = $this->paymentFor($order);
        $service = app(PaymentService::class);

        $service->applyStatus($payment, $this->midtransStatus('settlement'));
        $service->applyStatus($payment, $this->midtransStatus('settlement')); // notifikasi ganda

        $this->assertSame('paid', $order->fresh()->status);
        $this->assertSame(1, ETicket::where('order_id', $order->id)->count());
        $this->assertNotNull($payment->fresh()->paid_at);
        $this->assertSame('bank_transfer', $payment->fresh()->payment_type);
    }

    public function test_status_pending_tidak_menerbitkan_eticket(): void
    {
        $order = $this->orderFor($this->customer(), 50000);

        app(PaymentService::class)->applyStatus($this->paymentFor($order), $this->midtransStatus('pending'));

        $this->assertSame('pending', $order->fresh()->status);
        $this->assertSame(0, ETicket::count());
    }

    public function test_status_gagal_tidak_menerbitkan_eticket(): void
    {
        $order = $this->orderFor($this->customer(), 50000);

        app(PaymentService::class)->applyStatus($this->paymentFor($order), $this->midtransStatus('expire'));

        $this->assertSame('pending', $order->fresh()->status);
        $this->assertSame(0, ETicket::count());
    }

    public function test_nominal_tidak_cocok_tidak_menerbitkan_eticket(): void
    {
        $order = $this->orderFor($this->customer(), 50000);

        app(PaymentService::class)->applyStatus($this->paymentFor($order), $this->midtransStatus('settlement', '10000.00'));

        $this->assertSame('pending', $order->fresh()->status);
        $this->assertSame(0, ETicket::count());
    }

    public function test_capture_dengan_fraud_challenge_tidak_dianggap_lunas(): void
    {
        $order = $this->orderFor($this->customer(), 50000);
        $service = app(PaymentService::class);

        $service->applyStatus($this->paymentFor($order), $this->midtransStatus('capture', '50000.00', 'challenge'));
        $this->assertSame('pending', $order->fresh()->status);

        $service->applyStatus($order->payments()->first(), $this->midtransStatus('capture', '50000.00', 'accept'));
        $this->assertSame('paid', $order->fresh()->status);
    }

    public function test_signature_diperiksa(): void
    {
        $service = app(PaymentService::class);
        $payload = ['order_id' => 'TNP-1', 'status_code' => '200', 'gross_amount' => '50000.00'];
        $payload['signature_key'] = hash('sha512', 'TNP-1'.'200'.'50000.00'.self::KEY);

        $this->assertTrue($service->verifySignature($payload));
        $this->assertFalse($service->verifySignature(['signature_key' => 'palsu'] + $payload));
    }

    public function test_notifikasi_dengan_signature_palsu_ditolak(): void
    {
        $this->postJson('/midtrans/notification', [
            'order_id' => 'TNP-1', 'status_code' => '200', 'gross_amount' => '50000.00', 'signature_key' => 'palsu',
        ])->assertForbidden();
    }

    public function test_notifikasi_valid_memverifikasi_ke_server_lalu_menerbitkan_eticket(): void
    {
        $order = $this->orderFor($this->customer(), 50000);
        $payment = $this->paymentFor($order, 'TNP-WEBHOOK-1');

        // Pura-pura jawaban server Midtrans (tidak ada akses internet di tes).
        $this->partialMock(PaymentService::class, function ($mock) {
            $mock->shouldReceive('fetchStatus')->once()->with('TNP-WEBHOOK-1')->andReturn($this->midtransStatus('settlement'));
        });

        $payload = ['order_id' => 'TNP-WEBHOOK-1', 'status_code' => '200', 'gross_amount' => '50000.00'];
        $payload['signature_key'] = hash('sha512', 'TNP-WEBHOOK-1'.'200'.'50000.00'.self::KEY);

        $this->postJson('/midtrans/notification', $payload)->assertOk();

        $this->assertSame('paid', $order->fresh()->status);
        $this->assertSame(1, ETicket::where('order_id', $order->id)->count());
    }

    public function test_notifikasi_untuk_pembayaran_tak_dikenal_menghasilkan_404(): void
    {
        $payload = ['order_id' => 'TIDAK-ADA', 'status_code' => '200', 'gross_amount' => '1000.00'];
        $payload['signature_key'] = hash('sha512', 'TIDAK-ADA'.'200'.'1000.00'.self::KEY);

        $this->postJson('/midtrans/notification', $payload)->assertNotFound();
    }

    public function test_eticket_hanya_bisa_dibuka_pemiliknya(): void
    {
        $owner = $this->customer();
        $order = $this->orderFor($owner, 50000);
        app(PaymentService::class)->applyStatus($this->paymentFor($order), $this->midtransStatus('settlement'));
        $eticket = ETicket::firstOrFail();

        $this->actingAs($this->customer())->get("/pelanggan/etiket/{$eticket->id}")->assertForbidden();
        $this->actingAs($owner)->get("/pelanggan/etiket/{$eticket->id}")->assertOk()->assertSee($eticket->ticket_code);
    }
}
