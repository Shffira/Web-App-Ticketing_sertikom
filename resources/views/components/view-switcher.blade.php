@props(['name', 'default' => 'large'])

<div class="vs-bar" role="group" aria-label="Pilih tampilan daftar">
    <span class="vs-hint">Tampilan</span>
    <div class="vs-group" data-vs-switch="{{ $name }}" data-default="{{ $default }}">
        <button type="button" data-mode="large" aria-pressed="false" title="Kartu besar">
            <svg aria-hidden="true" viewBox="0 0 20 20" width="18" height="18" fill="currentColor"><rect x="2" y="2" width="7" height="7" rx="1.5"/><rect x="11" y="2" width="7" height="7" rx="1.5"/><rect x="2" y="11" width="7" height="7" rx="1.5"/><rect x="11" y="11" width="7" height="7" rx="1.5"/></svg>
            <span>Kartu besar</span>
        </button>
        <button type="button" data-mode="small" aria-pressed="false" title="Kartu kecil">
            <svg aria-hidden="true" viewBox="0 0 20 20" width="18" height="18" fill="currentColor"><rect x="1.5" y="1.5" width="4.5" height="4.5" rx="1"/><rect x="7.7" y="1.5" width="4.5" height="4.5" rx="1"/><rect x="13.9" y="1.5" width="4.5" height="4.5" rx="1"/><rect x="1.5" y="7.7" width="4.5" height="4.5" rx="1"/><rect x="7.7" y="7.7" width="4.5" height="4.5" rx="1"/><rect x="13.9" y="7.7" width="4.5" height="4.5" rx="1"/><rect x="1.5" y="13.9" width="4.5" height="4.5" rx="1"/><rect x="7.7" y="13.9" width="4.5" height="4.5" rx="1"/><rect x="13.9" y="13.9" width="4.5" height="4.5" rx="1"/></svg>
            <span>Kartu kecil</span>
        </button>
        <button type="button" data-mode="list" aria-pressed="false" title="Daftar">
            <svg aria-hidden="true" viewBox="0 0 20 20" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 5h14M3 10h14M3 15h14"/></svg>
            <span>Daftar</span>
        </button>
        <button type="button" data-mode="table" aria-pressed="false" title="Rincian (tabel)">
            <svg aria-hidden="true" viewBox="0 0 20 20" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="2.5" y="3.5" width="15" height="13" rx="1.5"/><path d="M2.5 8h15M2.5 12h15M8 3.5v13"/></svg>
            <span>Rincian</span>
        </button>
    </div>
</div>

@once
<style>
    .vs-bar{display:flex;align-items:center;gap:10px}
    .vs-hint{font-weight:700;font-size:14px;color:#fff;text-shadow:0 1px 3px rgba(0,0,0,.45)}
    .vs-group{display:inline-flex;gap:2px;padding:4px;background:#fff;border:1px solid #e5e7eb;border-radius:14px;box-shadow:0 2px 8px rgba(15,23,42,.12)}
    .vs-group button{display:inline-flex;align-items:center;gap:6px;padding:8px 12px;border:0;border-radius:10px;background:transparent;color:#334155;font:inherit;font-size:14px;font-weight:700;cursor:pointer}
    .vs-group button:hover{background:#EEF0FB}
    .vs-group button[aria-pressed="true"]{background:#1A1F8C;color:#fff}
    .vs-group button:focus-visible{outline:3px solid #FFC20E;outline-offset:2px}

    .vs-items{display:grid;gap:16px}
    .vs[data-view="large"] .vs-items{grid-template-columns:repeat(2,minmax(0,1fr))}
    .vs[data-view="small"] .vs-items{grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:12px}
    .vs[data-view="list"] .vs-items{grid-template-columns:1fr;gap:8px}
    .vs[data-view="table"] .vs-items{display:none}
    .vs:not([data-view="table"]) .vs-table{display:none}
    .vs-table{background:#fff;border-radius:20px;padding:16px 20px;overflow-x:auto}

    .vs-item{background:#fff;border-radius:20px;padding:22px;display:flex;flex-direction:column;gap:4px;min-width:0}
    .vs-code{margin:0;font-size:14px;color:#64748b}
    .vs-title{margin:0;font-weight:800;color:#0f172a;font-size:18px}
    .vs-meta{margin:0;font-size:14px;color:#475569}
    .vs-extra{display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-top:4px;font-weight:800;color:#1A1F8C}
    .vs-act{display:flex;flex-wrap:wrap;align-items:center;gap:12px;margin-top:10px}
    .vs-btn{display:inline-block;padding:10px 18px;background:#1A1F8C;color:#fff;border-radius:12px;font-weight:700;text-decoration:none;white-space:nowrap}
    .vs-btn:hover{background:#12166B;color:#fff}
    .vs-link{font-weight:700;color:#2E6B3A;text-decoration:underline;text-underline-offset:2px}

    .vs[data-view="small"] .vs-item{padding:14px;border-radius:14px;gap:2px}
    .vs[data-view="small"] .vs-title{font-size:15px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
    .vs[data-view="small"] .vs-meta,.vs[data-view="small"] .vs-code{font-size:12px}
    .vs[data-view="small"] .vs-btn{padding:7px 12px;font-size:13px}
    .vs[data-view="small"] .vs-act{margin-top:6px}

    .vs[data-view="list"] .vs-item{flex-direction:row;align-items:center;gap:18px;padding:12px 18px;border-radius:12px}
    .vs[data-view="list"] .vs-code{flex:none;width:150px}
    .vs[data-view="list"] .vs-title{flex:1;font-size:16px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
    .vs[data-view="list"] .vs-meta{flex:none;width:190px}
    .vs[data-view="list"] .vs-extra,.vs[data-view="list"] .vs-act{margin-top:0;flex:none}
    .vs[data-view="list"] .vs-btn{padding:7px 14px;font-size:14px}

    @media (max-width:760px){
        .vs[data-view="large"] .vs-items{grid-template-columns:1fr}
        .vs[data-view="list"] .vs-item{flex-wrap:wrap;gap:6px 14px}
        .vs[data-view="list"] .vs-code,.vs[data-view="list"] .vs-meta{width:auto}
        .vs[data-view="list"] .vs-title{flex:1 1 100%;white-space:normal}
        .vs-group button span{display:none}
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var modes = ['large', 'small', 'list', 'table'];
        document.querySelectorAll('[data-vs-switch]').forEach(function (bar) {
            var name = bar.getAttribute('data-vs-switch');
            var target = document.querySelector('[data-vs-target="' + name + '"]');
            if (!target) { return; }

            function apply(mode, save) {
                target.setAttribute('data-view', mode);
                bar.querySelectorAll('button[data-mode]').forEach(function (b) {
                    b.setAttribute('aria-pressed', b.getAttribute('data-mode') === mode ? 'true' : 'false');
                });
                if (save) { try { localStorage.setItem('vs:' + name, mode); } catch (e) {} }
            }

            var saved = null;
            try { saved = localStorage.getItem('vs:' + name); } catch (e) {}
            apply(modes.indexOf(saved) > -1 ? saved : (bar.getAttribute('data-default') || 'large'), false);

            bar.addEventListener('click', function (event) {
                var button = event.target.closest('button[data-mode]');
                if (button) { apply(button.getAttribute('data-mode'), true); }
            });
        });
    });
</script>
@endonce
