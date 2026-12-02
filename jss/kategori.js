let categories=[
{id:1,name:'Gaji',type:'Pemasukan',icon:'✦',color:'sage'},{id:2,name:'Bonus',type:'Pemasukan',icon:'✦',color:'amber'},{id:3,name:'Freelance',type:'Pemasukan',icon:'◈',color:'blue'},{id:4,name:'Investasi',type:'Pemasukan',icon:'↗',color:'violet'},
{id:5,name:'Makanan',type:'Pengeluaran',icon:'♧',color:'amber'},{id:6,name:'Transportasi',type:'Pengeluaran',icon:'↗',color:'blue'},{id:7,name:'Belanja',type:'Pengeluaran',icon:'▣',color:'rose'},{id:8,name:'Tagihan',type:'Pengeluaran',icon:'⌂',color:'sage'},{id:9,name:'Kesehatan',type:'Pengeluaran',icon:'♡',color:'rose'},{id:10,name:'Hiburan',type:'Pengeluaran',icon:'✦',color:'violet'}];
let activeTab='Semua', editingId=null;
const $=id=>document.getElementById(id);
function renderCategories(){
 const income=categories.filter(c=>c.type==='Pemasukan').length, expense=categories.length-income;
 $('totalCategories').textContent=categories.length+' kategori';$('incomeCategories').textContent=income+' kategori';$('expenseCategories').textContent=expense+' kategori';
 $('allCount').textContent=categories.length;$('inCount').textContent=income;$('outCount').textContent=expense;
 const visible=categories.filter(c=>activeTab==='Semua'||c.type===activeTab);
 $('categoryGrid').innerHTML=visible.map(c=>`<article class="category-card"><div class="category-card-top"><span class="category-symbol ${c.color}">${c.icon}</span><button class="category-more" data-edit="${c.id}" aria-label="Edit kategori ${safe(c.name)}">•••</button></div><h3>${safe(c.name)}</h3><div class="category-card-bottom"><span class="type-badge ${c.type==='Pemasukan'?'income-badge':'expense-badge'}">${c.type}</span><button class="category-delete" data-delete="${c.id}">Hapus</button></div></article>`).join('');
 $('categoryEmpty').hidden=visible.length>0;
}
function safe(s){return s.replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}
function openModal(category=null){editingId=category?.id??null;$('categoryModalTitle').textContent=category?'Edit kategori':'Tambah kategori';$('categoryName').value=category?.name??'';$('categoryType').value=category?.type??'Pengeluaran';$('categoryIcon').value=category?.icon??'◈';$('categoryColor').value=category?.color??'sage';$('categoryModal').hidden=false;$('categoryName').focus();}
function closeModal(){$('categoryModal').hidden=true;editingId=null;}
$('addCategory').addEventListener('click',()=>openModal());$('closeCategoryModal').addEventListener('click',closeModal);
$('categoryModal').addEventListener('click',e=>{if(e.target===$('categoryModal'))closeModal();});
$('categoryForm').addEventListener('submit',e=>{e.preventDefault();const item={id:editingId??Date.now(),name:$('categoryName').value.trim(),type:$('categoryType').value,icon:$('categoryIcon').value,color:$('categoryColor').value};if(editingId){categories=categories.map(c=>c.id===editingId?item:c);}else{categories.push(item);}renderCategories();e.target.reset();closeModal();});
document.querySelectorAll('.category-tab').forEach(btn=>btn.addEventListener('click',()=>{activeTab=btn.dataset.tab;document.querySelectorAll('.category-tab').forEach(b=>b.classList.toggle('active',b===btn));renderCategories();}));
$('categoryGrid').addEventListener('click',e=>{const edit=e.target.closest('[data-edit]'), del=e.target.closest('[data-delete]');if(edit){const c=categories.find(x=>x.id===Number(edit.dataset.edit));openModal(c);}if(del){const c=categories.find(x=>x.id===Number(del.dataset.delete));if(confirm(`Hapus kategori "${c.name}"?`)){categories=categories.filter(x=>x.id!==c.id);renderCategories();}}});
$('menuToggle')?.addEventListener('click',()=>$('sidebar').classList.toggle('open'));renderCategories();
