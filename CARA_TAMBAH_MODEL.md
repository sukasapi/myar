# 📝 Cara Menambahkan Model GLB Baru

Panduan lengkap untuk menambahkan model 3D baru ke aplikasi 3D & AR Viewer.

## 🎯 Langkah 1: Siapkan File GLB

### Format yang Didukung:
- **GLB** (Recommended) - Binary format dari glTF
- **GLTF** - JSON format dari glTF

### Tips Optimasi:
- **Ukuran file**: Maksimal 10MB untuk performa optimal
- **Polygon count**: Kurangi detail yang tidak perlu
- **Texture**: Kompres texture untuk mengurangi ukuran file
- **Center model**: Pastikan model sudah di-center di software 3D

## 📁 Langkah 2: Upload File

### Lokasi Folder:
```
public/assets/
├── baju.glb              # Model default
├── model-baru.glb        # Model baru Anda
├── kursi-gaming.glb      # Model lain
└── ...
```

### Cara Upload:
1. **Local Development**: Copy file ke folder `public/assets/`
2. **Shared Hosting**: Upload via File Manager atau FTP ke folder `public/assets/`

## 🔧 Langkah 3: Update Data Model

Edit file `app/Http/Controllers/GalleryController.php`:

### Tambahkan Model Baru di Array `getModelsData()`:

```php
private function getModelsData()
{
    return [
        // ... model existing ...
        [
            'id' => 9, // ID unik (increment dari ID terakhir)
            'title' => 'Nama Model Baru',
            'description' => 'Deskripsi model yang menarik dan informatif',
            'category' => 'fashion', // fashion, furniture, electronics, art
            'tags' => ['tag1', 'tag2', 'tag3'], // Tags untuk pencarian
            'model_path' => 'assets/model-baru.glb', // Path ke file model
            'preview_icon' => '🎮', // Emoji untuk preview
            'ar_enabled' => true, // Apakah mendukung AR
            'file_size' => '3.2 MB', // Ukuran file
            'polygons' => '20K', // Jumlah polygon
            'textures' => '5' // Jumlah texture
        ]
    ];
}
```

## 📋 Template Data Model

```php
[
    'id' => 0,                    // ID unik (integer)
    'title' => 'Nama Model',      // Judul model
    'description' => 'Deskripsi', // Deskripsi singkat
    'category' => 'fashion',      // Kategori: fashion, furniture, electronics, art
    'tags' => ['tag1', 'tag2'],   // Array tags untuk pencarian
    'model_path' => 'assets/',    // Path relatif ke file model
    'preview_icon' => '🎮',        // Emoji untuk preview
    'ar_enabled' => true,          // Boolean: support AR atau tidak
    'file_size' => '0 MB',         // String: ukuran file
    'polygons' => '0K',           // String: jumlah polygon
    'textures' => '0'             // String: jumlah texture
]
```

## 🎨 Kategori yang Tersedia

### Fashion 👕
- Pakaian, sepatu, aksesoris
- Tags: fashion, clothing, shoes, accessories

### Furniture 🪑
- Perabotan rumah dan kantor
- Tags: furniture, chair, desk, table

### Electronics 📱
- Gadget dan peralatan elektronik
- Tags: electronics, phone, laptop, gadget

### Art 🎨
- Karya seni dan dekorasi
- Tags: art, sculpture, decoration, creative

## 🔧 Langkah 4: Test Model

### 1. Clear Cache Laravel:
```bash
php artisan view:clear
php artisan config:clear
```

### 2. Test di Browser:
- Buka halaman gallery: `http://127.0.0.1:8000/gallery`
- Cari model baru Anda
- Klik "Lihat dalam 3D" untuk test viewer

### 3. Test Direct Access:
- Akses file langsung: `http://127.0.0.1:8000/assets/model-baru.glb`
- Pastikan file bisa diakses tanpa error

## 🐛 Troubleshooting

### Model Tidak Muncul:
- Check path file model di `model_path`
- Pastikan file GLB ada di folder `public/assets/`
- Check console browser untuk error
- Verify format file adalah GLB

### AR Tidak Bekerja:
- Pastikan `ar_enabled: true`
- Check model complexity (terlalu kompleks bisa gagal)
- Test di device fisik (bukan emulator)

### Performance Issues:
- Reduce polygon count
- Compress textures
- Check file size

## 📱 Contoh Lengkap

### File: `public/assets/sepatu-nike.glb`

### Update Controller:
```php
[
    'id' => 9,
    'title' => 'Sepatu Nike Air Max',
    'description' => 'Sepatu olahraga Nike dengan teknologi Air Max yang nyaman',
    'category' => 'fashion',
    'tags' => ['nike', 'shoes', 'sport', 'airmax'],
    'model_path' => 'assets/sepatu-nike.glb',
    'preview_icon' => '👟',
    'ar_enabled' => true,
    'file_size' => '4.5 MB',
    'polygons' => '28K',
    'textures' => '6'
]
```

## 🚀 Langkah 5: Deploy ke Production

### Shared Hosting:
1. Upload file GLB ke folder `public/assets/`
2. Upload file controller yang sudah diupdate
3. Clear cache di hosting
4. Test di domain production

### VPS/Server:
1. Upload file via Git atau FTP
2. Run `php artisan view:clear`
3. Set permission file yang tepat
4. Test di domain production

---

**Happy Modeling! 🎮✨**
