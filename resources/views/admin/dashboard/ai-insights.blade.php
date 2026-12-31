<div class="card mb-3" id="aiInsightsCard">
    <div class="card-header d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <div style="width:32px;height:32px;border-radius:8px;background:linear-gradient(135deg,#6c63ff,#2c7be5);display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-robot text-white" style="font-size:.8rem;"></i>
            </div>
            <div>
                <h6 class="mb-0">AI Product Insights</h6>
                <p class="mb-0 fs-11 text-500" id="insightTimestamp">Powered by Groq</p>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-sm btn-falcon-default d-none" id="refreshInsightBtn" onclick="loadInsights(true)">
                <i class="fas fa-sync-alt me-1"></i> Refresh
            </button>
            <button class="btn btn-sm btn-primary" id="generateInsightBtn" onclick="loadInsights(false)">
                <i class="fas fa-magic me-1"></i> Generate Insights
            </button>
        </div>
    </div>

    <div class="card-body">

        
        <div id="insightInitial" class="text-center py-4">
            <div class="mb-3" style="font-size:2.5rem;">🤖</div>
            <h6 class="text-700 mb-1">AI-Powered Product Analysis</h6>
            <p class="text-500 fs-10 mb-3">
                Click "Generate Insights" to get an AI-ranked analysis of your best-selling and underperforming products with actionable recommendations.
            </p>
            <div class="d-flex justify-content-center gap-3 fs-11 text-500">
                <span><i class="fas fa-check-circle text-success me-1"></i>Free (Groq API)</span>
                <span><i class="fas fa-bolt text-warning me-1"></i>~5 seconds</span>
                <span><i class="fas fa-database text-primary me-1"></i>Cached 24h</span>
            </div>
        </div>

        
        <div id="insightLoading" class="text-center py-5 d-none">
            <div class="spinner-border text-primary mb-3" role="status" style="width:2.5rem;height:2.5rem;"></div>
            <p class="text-500 fs-10 mb-0">Analyzing your products with AI...</p>
        </div>

        
        <div id="insightError" class="d-none">
            <div class="alert alert-danger d-flex align-items-start gap-2 mb-0">
                <i class="fas fa-exclamation-triangle mt-1"></i>
                <div>
                    <strong>Could not generate insights.</strong>
                    <p class="mb-0 fs-11" id="insightErrorMsg"></p>
                    <p class="mb-0 fs-11 mt-1">Make sure <code>GROQ_API_KEY</code> is set in your <code>.env</code> file.
                    Get a free key at <strong>console.groq.com</strong></p>
                </div>
            </div>
        </div>

        
        <div id="insightResults" class="d-none">

            
            <div class="alert alert-soft-primary d-flex align-items-center gap-2 mb-3 py-2"
                 style="background:rgba(44,123,229,.08);border:1px solid rgba(44,123,229,.2);border-radius:.5rem;">
                <i class="fas fa-chart-line text-primary"></i>
                <span class="fs-10 text-700" id="insightSummary"></span>
            </div>

            <div class="row g-3">

                
                <div class="col-lg-4">
                    <h6 class="mb-2 fs-10 fw-bold text-uppercase d-flex align-items-center gap-2"
                        style="color:#00d27a;">
                        <i class="fas fa-fire" style="font-size:1rem;color:#00d27a;"></i>
                        Best Performing
                    </h6>
                    <div id="bestPerformingList"></div>
                </div>

                
                <div class="col-lg-4">
                    <h6 class="mb-2 fs-10 fw-bold text-uppercase d-flex align-items-center gap-2"
                        style="color:#e63946;">
                        <i class="fas fa-exclamation-triangle" style="font-size:1rem;color:#e63946;"></i>
                        Needs Attention
                    </h6>
                    <div id="underperformingList"></div>
                </div>

                
                <div class="col-lg-4">
                    <h6 class="mb-2 fs-10 fw-bold text-uppercase d-flex align-items-center gap-2"
                        style="color:#2c7be5;">
                        <i class="fas fa-tags" style="font-size:1rem;color:#2c7be5;"></i>
                        Category Insights
                    </h6>
                    <div id="categoryInsightList"></div>
                </div>

            </div>
        </div>

    </div>
</div>

@push('custom-script')
<script>
(function () {
    
    fetch('{{ route('admin.dashboard.insights.status') }}', {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(res => {
        if (res.has_cache && res.data) {
            renderInsights(res.data, res.generated_at);
        }
    });
})();

function loadInsights(force) {
    const url   = force
        ? '{{ route('admin.dashboard.insights.refresh') }}'
        : '{{ route('admin.dashboard.insights.generate') }}';

    document.getElementById('insightInitial').classList.add('d-none');
    document.getElementById('insightError').classList.add('d-none');
    document.getElementById('insightResults').classList.add('d-none');
    document.getElementById('insightLoading').classList.remove('d-none');
    document.getElementById('generateInsightBtn').disabled = true;
    document.getElementById('refreshInsightBtn').disabled  = true;

    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN':    document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
            'X-Requested-With':'XMLHttpRequest',
            'Content-Type':    'application/json',
        }
    })
    .then(r => r.json())
    .then(res => {
        document.getElementById('insightLoading').classList.add('d-none');
        document.getElementById('generateInsightBtn').disabled = false;
        document.getElementById('refreshInsightBtn').disabled  = false;

        if (!res.success || !res.data) {
            showError(res.error || 'Unknown error');
            return;
        }
        renderInsights(res.data, res.generated_at);
    })
    .catch(err => {
        document.getElementById('insightLoading').classList.add('d-none');
        document.getElementById('generateInsightBtn').disabled = false;
        document.getElementById('refreshInsightBtn').disabled  = false;
        showError(err.message);
    });
}

function renderInsights(data, generatedAt) {
    if (!data || data.success === false) {
        showError(data?.error || 'Failed to parse insights');
        return;
    }

    
    document.getElementById('insightSummary').textContent = data.summary || '';

    
    const bestEl = document.getElementById('bestPerformingList');
    bestEl.innerHTML = (data.best_performing || []).map(p => insightCard(p, 'success')).join('');

    
    const worstEl = document.getElementById('underperformingList');
    worstEl.innerHTML = (data.underperforming || []).map(p => insightCard(p, 'danger')).join('');

    
    const catEl = document.getElementById('categoryInsightList');
    catEl.innerHTML = (data.category_insights || []).map(c => categoryCard(c)).join('');

    
    if (generatedAt) {
        const d = new Date(generatedAt);
        document.getElementById('insightTimestamp').textContent =
            'Last updated: ' + d.toLocaleDateString() + ' ' + d.toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'});
    }

    document.getElementById('insightResults').classList.remove('d-none');
    document.getElementById('generateInsightBtn').classList.add('d-none');
    document.getElementById('refreshInsightBtn').classList.remove('d-none');
}

function insightCard(item, type) {
    const scoreColor = type === 'success' ? '#00d27a' : '#e63946';
    const scoreBg    = type === 'success' ? 'rgba(0,210,122,.1)' : 'rgba(230,57,70,.08)';
    return `
    <div class="border rounded p-2 mb-2" style="border-color:${scoreColor}33!important">
        <div class="d-flex align-items-start justify-content-between mb-1">
            <span class="fw-semi-bold fs-10 text-1100">${escHtml(item.name)}</span>
            <span class="badge fs-11 fw-bold ms-2 flex-shrink-0"
                  style="background:${scoreBg};color:${scoreColor};">${item.score ?? '—'}</span>
        </div>
        <p class="mb-1 fs-11 text-600">${escHtml(item.reason)}</p>
        <p class="mb-0 fs-11 text-primary fw-semi-bold">
            <i class="fas fa-lightbulb me-1"></i>${escHtml(item.action)}
        </p>
    </div>`;
}

function categoryCard(cat) {
    return `
    <div class="border rounded p-2 mb-2">
        <div class="d-flex align-items-center gap-1 mb-1">
            <i class="fas fa-tag text-primary fs-11"></i>
            <span class="fw-semi-bold fs-10 text-1100">${escHtml(cat.name)}</span>
        </div>
        <p class="mb-0 fs-11 text-600">${escHtml(cat.insight)}</p>
    </div>`;
}

function showError(msg) {
    document.getElementById('insightErrorMsg').textContent = msg;
    document.getElementById('insightError').classList.remove('d-none');
    document.getElementById('insightInitial').classList.add('d-none');
}

function escHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')
        .replace(/"/g,'&quot;').replace(/'/g,'&#039;');
}
</script>
@endpush
