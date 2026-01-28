<main 
    x-data="{
        showModal: false,
        isEdit: false,
        async submitForm(e) {
            console.log('data dummy');
            const formData = new FormData(e.target);
            const action = this.isEdit ? 'edit' : 'store';
            
            try {
                const response = await fetch(`index.php?&action=${action}`, {
                    method: 'POST',
                    body: formData
                });
                

                if (response.ok) {
                    alert('Data berhasil disimpan!');
                    this.showModal = false;
                    window.location.reload();
                }
            } catch (error) {
                console.error('Error:', error);
            }
        },
        editProduct(prd) {
            this.isEdit = true;
            this.showModal = true;
            console.log('prd bang: ', prd);
            
            // Mengisi form secara manual (pastikan input di form memiliki id yang sesuai atau gunakan x-model)
            // Cara termudah jika tidak pakai x-model:
            document.getElementsByName('id')[0].value = prd.id;
            document.getElementsByName('nama_barang')[0].value = prd.nama_barang;
            document.getElementsByName('kategori')[0].value = prd.kategori;
            document.getElementsByName('stok')[0].value = prd.stok;
            document.getElementsByName('harga')[0].value = prd.harga;
        },
        async deleteProduct(id) {
            if (!confirm('Apakah Anda yakin ingin menghapus barang ini?')) return;

            try {
                const formData = new FormData();
                formData.append('id', id);

                const response = await fetch('index.php?&action=delete', {
                    method: 'POST',
                    body: formData
                });

                if (response.ok) {
                    window.location.reload(); // Refresh untuk update tabel
                } else {
                    alert('Gagal menghapus data.');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan koneksi.');
            }
        }
    }"
    class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        
    <div class="mb-8 flex flex-col md:flex-row md:items-end md:justify-between gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900 font-tight">Manajemen Stok</h1>
            <p class="text-sm md:text-base text-gray-500">Pantau dan kelola aset barang inventori secara efisien.</p>
        </div>
        
        <button @click="showModal = true" class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-sm font-bold transition-all transform hover:scale-[1.02] active:scale-95 shadow-lg shadow-blue-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Barang Baru
        </button>
    </div>

    <div class="bg-white shadow-xl shadow-gray-200/50 border border-gray-200 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">No</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">Detail Barang</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest hidden md:table-cell">Kategori</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest text-center">Stok</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">Harga Satuan</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-widest">Opsi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                  <?php foreach ($data['produk'] as $key => $prd) : ?>
                    <tr class="hover:bg-blue-50/30 transition-colors group">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-400"><?= $key + 1; ?></td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-bold text-gray-900 group-hover:text-blue-700 transition-colors"><?= $prd['nama_barang']; ?></div>
                            <div class="text-xs text-gray-500 md:hidden mt-0.5"><?= $prd['kategori']; ?></div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 hidden md:table-cell"><?= $prd['kategori']; ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-700">
                                <?= $prd['stok']; ?> Pcs
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-semibold tracking-wide">Rp <?= number_format($prd['harga'],0,',','.'); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <div class="flex justify-center items-center gap-1">
                                <button 
                                    @click="editProduct(<?= htmlspecialchars(json_encode($prd)); ?>)" 
                                    class="p-2 text-amber-500 hover:bg-amber-50 rounded-lg transition-all" 
                                    title="Ubah Data">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                </button>
                                <button 
                                    @click="deleteProduct(<?= $prd['id']; ?>)" 
                                    class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-all" 
                                    title="Hapus Data">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-100">
            <p class="text-xs text-gray-400 font-medium italic">* Klik ikon pensil untuk mengubah atau ikon sampah untuk menghapus data.</p>
        </div>
    </div>
    <div x-show="showModal" 
         class="fixed inset-0 z-[60] overflow-y-auto" 
         x-cloak>
        
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm transition-opacity" @click="showModal = false"></div>
    
        <div class="flex min-h-full items-center justify-center p-4">
            <div x-show="showModal" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="relative w-full max-w-lg transform overflow-hidden rounded-2xl bg-white p-6 shadow-2xl transition-all">
                
                <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-900" 
                    x-text="isEdit ? 'Edit Data Barang' : 'Input Barang Baru'">
                </h3>                    <button @click="showModal = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
    
                <form
                    @submit.prevent="submitForm($event)"
                    id="barangForm"
                    method="POST" 
                    class="space-y-4">
                    <input type="text" name="id" class="hidden">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Barang</label>
                        <input type="text" name="nama_barang" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Kategori</label>
                            <select name="kategori" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none">
                                <option>Elektronik</option>
                                <option>Pakaian</option>
                                <option>Makanan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Stok</label>
                            <input type="number" name="stok" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                    </div>
    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Harga Satuan (Rp)</label>
                        <input type="number" name="harga" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
    
                    <div class="flex justify-end gap-3 mt-8">
                        <button type="button" @click="showModal = false" class="px-5 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-100 rounded-xl transition">Batal</button>
                        <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-xl shadow-lg shadow-blue-200 transition">Simpan Barang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>