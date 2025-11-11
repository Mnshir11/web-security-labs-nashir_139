# Web Security Labs

## Tujuan
Mendemonstrasikan perbedaan antara versi rentan (vulnerable) dan aman (secure) dari empat kerentanan web umum.

## Modul
1. **Login (SQL Injection)**  
   - Rentan: Query langsung tanpa filter.  
   - Aman: Gunakan prepared statement.
2. **Komentar (XSS)**  
   - Rentan: Script bisa dieksekusi.  
   - Aman: Gunakan `htmlspecialchars()`.
3. **Upload File (Upload Injection)**  
   - Rentan: Bisa upload PHP.  
   - Aman: Batasi tipe file & ubah nama.
4. **Profil (Broken Access Control)**  
   - Rentan: Tidak cek role.  
   - Aman: Validasi session & role user.

## Struktur
 web-security-labs_nama_nim/
├── vulnerable/
├── secure/
├── config.php
├── index.php
└── README.md