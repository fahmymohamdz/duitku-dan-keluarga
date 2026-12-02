document.addEventListener('DOMContentLoaded', () => {
    'use strict';

    const $ = id => document.getElementById(id);
    const sidebar = $('sidebar');
    $('menuToggle')?.addEventListener('click', () => sidebar?.classList.toggle('open'));

    const chartData = window.DUITKU_DASHBOARD_DATA || {labels: [], income: [], expense: []};
    const canvas = $('financeChart');
    if (canvas && window.Chart) {
        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: chartData.labels,
                datasets: [
                    {label: 'Pemasukan', data: chartData.income, backgroundColor: '#3678e8', borderRadius: 5, barThickness: 13},
                    {label: 'Pengeluaran', data: chartData.expense, backgroundColor: '#b8cff5', borderRadius: 5, barThickness: 13}
                ]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: {legend: {display: false}, tooltip: {callbacks: {
                    label: ctx => `${ctx.dataset.label}: Rp ${Number(ctx.raw || 0).toLocaleString('id-ID')}`
                }}},
                scales: {
                    x: {grid: {display: false}, border: {display: false}, ticks: {color: '#8b97a8'}},
                    y: {beginAtZero: true, grid: {color: '#edf1f6'}, border: {display: false},
                        ticks: {color: '#9aa4b2', callback: value => 'Rp ' + Number(value).toLocaleString('id-ID')}}
                }
            }
        });
    }

    const modal = $('transactionModal');
    const form = $('dashboardTransactionForm');
    const type = $('transactionType');
    const category = $('dashboardCategory');
    const feedback = $('dashboardFormFeedback');
    const openModal = async selectedType => {
        if (!modal || !form) return;
        form.reset();
        type.value = selectedType;
        $('modalTitle').textContent = `Tambah ${selectedType.toLowerCase()}`;
        $('transactionDate').value = new Date().toLocaleDateString('en-CA');
        feedback.textContent = '';
        modal.hidden = false;
        try {
            const response = await fetch('api/categories.php', {credentials: 'same-origin', headers: {'Accept': 'application/json'}});
            const result = await response.json();
            if (!response.ok) throw new Error(result.error || 'Gagal memuat kategori.');
            const apiType = selectedType === 'Pemasukan' ? 'income' : 'expense';
            const rows = (result.data || []).filter(item => item.type === apiType);
            category.innerHTML = '<option value="">Tanpa kategori</option>' + rows.map(item =>
                `<option value="${Number(item.id)}">${String(item.name).replace(/[&<>"']/g, ch => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[ch]))}</option>`
            ).join('');
        } catch (error) {
            feedback.textContent = error.message;
        }
    };

    $('quickIncome')?.addEventListener('click', () => openModal('Pemasukan'));
    $('quickExpense')?.addEventListener('click', () => openModal('Pengeluaran'));
    $('closeModal')?.addEventListener('click', () => { modal.hidden = true; });
    modal?.addEventListener('click', event => { if (event.target === modal) modal.hidden = true; });
    type?.addEventListener('change', () => {
        const selected = type.value;
        category.innerHTML = '<option value="">Memuat kategori...</option>';
        fetch('api/categories.php', {credentials: 'same-origin', headers: {'Accept': 'application/json'}})
            .then(r => r.json()).then(result => {
                const rows = (result.data || []).filter(item => item.type === (selected === 'Pemasukan' ? 'income' : 'expense'));
                category.innerHTML = '<option value="">Tanpa kategori</option>' + rows.map(item =>
                    `<option value="${Number(item.id)}">${String(item.name).replace(/[&<>"']/g, ch => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[ch]))}</option>`
                ).join('');
            }).catch(error => feedback.textContent = error.message);
    });

    form?.addEventListener('submit', async event => {
        event.preventDefault();
        feedback.textContent = '';
        const button = form.querySelector('[type="submit"]');
        const payload = {
            type: type.value === 'Pemasukan' ? 'income' : 'expense',
            title: $('transactionName').value.trim(),
            category_id: category.value || null,
            amount: Number($('transactionAmount').value),
            transaction_date: $('transactionDate').value,
            description: ''
        };
        if (!payload.title || !payload.amount || payload.amount <= 0 || !payload.transaction_date) {
            feedback.textContent = 'Lengkapi nama, nominal, dan tanggal transaksi.';
            return;
        }
        button.disabled = true;
        button.textContent = 'Menyimpan...';
        try {
            const response = await fetch('api/transactions.php', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
                body: JSON.stringify(payload)
            });
            const raw = await response.text();
            let result;
            try { result = JSON.parse(raw); } catch { throw new Error(`Respons server tidak valid (HTTP ${response.status}).`); }
            if (!response.ok) throw new Error(result.error || 'Transaksi gagal disimpan.');
            feedback.textContent = 'Transaksi berhasil disimpan.';
            window.location.reload();
        } catch (error) {
            feedback.textContent = error.message;
        } finally {
            button.disabled = false;
            button.textContent = 'Simpan transaksi';
        }
    });
});