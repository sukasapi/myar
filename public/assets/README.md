# Assets Folder

Folder ini berisi file-file aset 3D untuk aplikasi 3D & AR Viewer.

## File yang Diperlukan

### baju.glb
File model 3D dalam format GLB yang akan ditampilkan di viewer.

**Cara mendapatkan file GLB:**
1. Buat model 3D menggunakan software seperti Blender, Maya, atau 3ds Max
2. Export model ke format GLB (GL Transmission Format Binary)
3. Pastikan file tidak terlalu besar (disarankan < 10MB untuk performa optimal)
4. Letakkan file di folder ini dengan nama `baju.glb`

**Tips untuk model yang optimal:**
- Gunakan texture yang tidak terlalu besar
- Optimasi geometry untuk mengurangi polygon count
- Pastikan model sudah di-center dan scaled dengan baik
- Test model di browser sebelum upload

## Format File yang Didukung

- **GLB** (Recommended) - Binary format dari glTF
- **GLTF** - JSON format dari glTF (perlu file .bin dan texture terpisah)

## Struktur Folder

```
public/assets/
├── baju.glb          # Model 3D utama
├── models.json       # Data model untuk galeri
├── README.md         # File ini
└── [model-files]/    # Folder untuk model tambahan
```

## Upload ke Shared Hosting

1. Upload semua file di folder `public/assets/` ke server
2. Pastikan permission file sudah benar (644 untuk file, 755 untuk folder)
3. Test akses file melalui browser: `https://yourdomain.com/assets/baju.glb`

## Troubleshooting

**Error "File tidak dapat dimuat":**
- Pastikan file `baju.glb` ada di folder `public/assets/`
- Check permission file (harus readable)
- Pastikan file tidak corrupt
- Check console browser untuk error detail

**Model tidak muncul:**
- Pastikan format file adalah GLB atau GLTF
- Check ukuran file (jangan terlalu besar)
- Pastikan model sudah di-center di software 3D

## Laravel Integration

File di folder ini dapat diakses melalui:
- `asset('assets/baju.glb')` - Laravel helper
- `{{ asset('assets/baju.glb') }}` - Blade template
- `/assets/baju.glb` - Direct URL

Pastikan file ada di folder `public/assets/` agar dapat diakses oleh browser.