
const API_CATEGORIES = 'api/categories.php';

let categories = [];
let activeTab = 'Semua';
let editingId = null;
let categoryToDelete = null;

const $ = id => document.getElementById(id);

// ==============================
// API REQUEST
// ==============================

async function request(method = 'GET', data = null) {
    const options = {
        method,
        credentials: 'same-origin',
        headers: {
            Accept: 'application/json'
        }
    };

    if (data) {
        options.headers['Content-Type'] = 'application/json';
        options.body = JSON.stringify(data);
    }

    const response = await fetch(API_CATEGORIES, options);
    const text = await response.text();

    let result;

    try {
        result = JSON.parse(text);
    } catch {
        throw new Error(
            'Respons server bukan JSON. Periksa API categories.php.'
        );
    }

    if (!response.ok) {
        throw new Error(result.error || 'Terjadi kesalahan.');
    }

    return result;
}

// ==============================
// HELPER
// ==============================

function displayType(type) {
    return type === 'income' ? 'Pemasukan' : 'Pengeluaran';
}

function databaseType(type) {
    return type === 'Pemasukan' ? 'income' : 'expense';
}

function safe(value) {
    return String(value ?? '').replace(/[&<>"']/g, c => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    }[c]));
}

// ==============================
// CUSTOM TOAST NOTIFICATION
// ==============================

function showCategoryToast(
    message,
    title = 'Informasi'
) {
    const toast = $('categoryToast');

    if (!toast) {
        console.error('Elemen categoryToast belum tersedia.');
        return;
    }

    $('categoryToastTitle').textContent = title;
    $('categoryToastMessage').textContent = message;

    toast.hidden = false;
}

$('closeCategoryToast')?.addEventListener('click', () => {
    $('categoryToast').hidden = true;
});

// ==============================
// LOAD CATEGORIES
// ==============================

async function loadCategories() {
    try {
        const result = await request('GET');

        categories = (result.data || []).map(c => ({
            ...c,
            id: Number(c.id),
            type: displayType(c.type)
        }));

        renderCategories();

    } catch (error) {
        showCategoryToast(
            error.message,
            'Gagal memuat kategori'
        );
    }
}

// ==============================
// RENDER CATEGORIES
// ==============================

function renderCategories() {
    const income = categories.filter(
        c => c.type === 'Pemasukan'
    ).length;

    const expense = categories.length - income;

    $('totalCategories').textContent =
        categories.length + ' kategori';

    $('incomeCategories').textContent =
        income + ' kategori';

    $('expenseCategories').textContent =
        expense + ' kategori';

    $('allCount').textContent = categories.length;
    $('inCount').textContent = income;
    $('outCount').textContent = expense;

    const visible = categories.filter(c =>
        activeTab === 'Semua' || c.type === activeTab
    );

    $('categoryGrid').innerHTML = visible.map(c => `
        <article class="category-card">

            <div class="category-card-top">

                <span class="category-symbol ${safe(c.color)}">
                    ${safe(c.icon)}
                </span>

                <button
                    type="button"
                    class="category-more"
                    data-edit="${c.id}"
                    aria-label="Edit kategori ${safe(c.name)}">
                    •••
                </button>

            </div>

            <h3>${safe(c.name)}</h3>

            <div class="category-card-bottom">

                <span class="type-badge ${
                    c.type === 'Pemasukan'
                    ? 'income-badge'
                    : 'expense-badge'
                }">
                    ${c.type}
                </span>

                <button
                    type="button"
                    class="category-delete"
                    data-delete="${c.id}">
                    Hapus
                </button>

            </div>

        </article>
    `).join('');

    $('categoryEmpty').hidden = visible.length > 0;
}

// ==============================
// ADD / EDIT MODAL
// ==============================

function openModal(category = null) {
    editingId = category?.id ?? null;

    $('categoryModalTitle').textContent =
        category ? 'Edit kategori' : 'Tambah kategori';

    $('categoryName').value =
        category?.name ?? '';

    $('categoryType').value =
        category?.type ?? 'Pengeluaran';

    $('categoryIcon').value =
        category?.icon ?? '◈';

    $('categoryColor').value =
        category?.color ?? 'sage';

    $('categoryModal').hidden = false;
    $('categoryName').focus();
}

function closeModal() {
    $('categoryModal').hidden = true;
    editingId = null;
    $('categoryForm').reset();
}

// ==============================
// DELETE CONFIRMATION MODAL
// ==============================

function openDeleteModal(category) {
    categoryToDelete = category;

    $('deleteCategoryMessage').textContent =
        `Apakah kamu yakin ingin menghapus kategori "${category.name}"?`;

    $('deleteCategoryModal').hidden = false;
}

function closeDeleteModal() {
    $('deleteCategoryModal').hidden = true;
    categoryToDelete = null;
}

// ==============================
// ADD BUTTON
// ==============================

$('addCategory').addEventListener('click', () => {
    openModal();
});

$('closeCategoryModal').addEventListener('click', closeModal);

$('categoryModal').addEventListener('click', e => {
    if (e.target === $('categoryModal')) {
        closeModal();
    }
});

// ==============================
// CREATE & UPDATE
// ==============================

$('categoryForm').addEventListener('submit', async e => {
    e.preventDefault();

    // Simpan status sebelum closeModal() mereset editingId
    const categoryId = editingId;
    const isEditing = categoryId !== null;

    const data = {
        name: $('categoryName').value.trim(),
        type: databaseType($('categoryType').value),
        icon: $('categoryIcon').value,
        color: $('categoryColor').value
    };

    try {
        if (isEditing) {
            await request('PUT', {
                id: categoryId,
                ...data
            });
        } else {
            await request('POST', data);
        }

        closeModal();
        await loadCategories();

        showCategoryToast(
            isEditing
                ? 'Kategori berhasil diperbarui.'
                : 'Kategori berhasil ditambahkan.',
            'Berhasil'
        );

    } catch (error) {
        showCategoryToast(
            error.message,
            isEditing
                ? 'Gagal memperbarui kategori'
                : 'Gagal menambahkan kategori'
        );
    }
});

// ==============================
// CATEGORY FILTER
// ==============================

document.querySelectorAll('.category-tab').forEach(btn => {
    btn.addEventListener('click', () => {
        activeTab = btn.dataset.tab;

        document.querySelectorAll('.category-tab').forEach(b => {
            b.classList.toggle('active', b === btn);
        });

        renderCategories();
    });
});

// ==============================
// DELETE MODAL BUTTONS
// ==============================

$('closeDeleteModal').addEventListener(
    'click',
    closeDeleteModal
);

$('cancelDelete').addEventListener(
    'click',
    closeDeleteModal
);

$('deleteCategoryModal').addEventListener('click', e => {
    if (e.target === $('deleteCategoryModal')) {
        closeDeleteModal();
    }
});

// ==============================
// CONFIRM DELETE
// ==============================

$('confirmDelete').addEventListener('click', async () => {
    if (!categoryToDelete) return;

    const button = $('confirmDelete');

    button.disabled = true;
    button.textContent = 'Menghapus...';

    try {
        await request('DELETE', {
            id: categoryToDelete.id
        });

        closeDeleteModal();

        await loadCategories();

        showCategoryToast(
            'Kategori berhasil dihapus.',
            'Berhasil'
        );

    } catch (error) {
        closeDeleteModal();

        showCategoryToast(
            error.message,
            'Kategori tidak dapat dihapus'
        );

    } finally {
        button.disabled = false;
        button.textContent = 'Ya, Hapus';
    }
});

// ==============================
// ONE EVENT LISTENER FOR EDIT & DELETE
// ==============================

$('categoryGrid').addEventListener('click', e => {

    const edit = e.target.closest('[data-edit]');
    const del = e.target.closest('[data-delete]');

    if (edit) {
        const category = categories.find(
            c => c.id === Number(edit.dataset.edit)
        );

        if (category) {
            openModal(category);
        }

        return;
    }

    if (del) {
        const category = categories.find(
            c => c.id === Number(del.dataset.delete)
        );

        if (category) {
            openDeleteModal(category);
        }
    }

});

// ==============================
// MOBILE MENU
// ==============================

$('menuToggle')?.addEventListener('click', () => {
    $('sidebar').classList.toggle('open');
});

// ==============================
// INITIAL LOAD
// ==============================

loadCategories();
