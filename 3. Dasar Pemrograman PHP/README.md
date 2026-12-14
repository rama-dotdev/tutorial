PERTEMUAN-03
Pertemuan kali ini akan dibahas beberapa hal yang lebih praktis. Pertemuan diawali dengan sedikit perkenalan tentang infrastruktur sistem informasi yang pada hal ini spesifik pada sistem informasi berbasis web. Hal ini menjadi dasar dan awalan untuk memahami infrastruktur informasi yang lebih kompleks. Dimulai dengan definisi, sistem informasi berbasis web bekerja dengan menggabungkan aplikasi web (tampilan dan logika bisnis) dan infrastruktur TI (server, jaringan, penyimpanan data, serta keamanan) agar data bisa diakses lewat browser melalui internet.
Informasi ini berawal dari sebuah tempat penyimpanan yang disebut dengan server, lalu ditransmisikan (disebar) melalui konektifitas global yang sering disebut dengan Internet. Internet sendiri bukanlah sebuah benda fisik; namun sebuah ekosistem global hasil dari keterhubungan beberapa komputer membentuk sebuah jaringan (yang disebut jaringan Internet). Informasi tadi nantinya akan dikirim dalam beberapa paket-paket data, menggunakan aturan tertentu. Aturan-aturan tadi dimaksudkan agar komputer mengetahui bagaimana data tadi akan diperlakukan. Aturan tadi disebut protokol.
Protokol jaringan adalah aturan dan standar yang mengatur cara perangkat bertukar data dalam sebuah jaringan. Aturan ini memastikan perangkat dari merek atau sistem operasi berbeda bisa saling terhubung dan memahami data yang dikirim. Ada beberapa macam protokol yang sering digunakan:
• TCP/IP: Rangkaian aturan dasar komunikasi di internet.
• HTTP / HTTPS: Mengatur pengiriman halaman web antara browser dan server (HTTPS menambahkan lapisan keamanan).
• DNS: Menerjemahkan nama domain (seperti example.com) menjadi alamat IP.
• SMTP, POP3, IMAP: Mengatur pengiriman dan pengambilan email.
• FTP: Memindahkan file antarperangkat.
• UDP: Mengirim data cepat tanpa pengecekan ulang, cocok untuk live streaming atau voice call.
Sebuah informasi (dalam bentuk paket data tadi) melalui proses yang panjang dari awal pengiriman sampai bagaimana memastikan informasi tersebut sampai pada alamat tujuan. Dimulai dengan memecah data informasi menjadi paket binary yang merupakan Bahasa yang dimengerti komputer. Dengan beberapa data tadi kemudian masuk pada proses pen-labelan agar data yang menjadi satu informasi dapat digabung tanpa kehilangan data satupun. Komputer akhirnya dapat mengirimkan data tadi setelah ditentukan tipe data, enkripsi, dan metode pengiriman yang sesuai dengan data yang ada. Akhirnya, data dikirim dan proses yang sama dilakukan pada computer penerima. Semua proses tadi dibuat sebuah standard yang dikenal dengan Open System Interconnection (OSI) yang direpresentasikan dalam bentuk beberapa layer.
OSI Layer (Open Systems Interconnection model) secara definisi adalah kerangka konseptual tujuh lapisan yang menjelaskan bagaimana data dikirim dan diterima di jaringan komputer. Model ini membantu menyeragamkan komunikasi antar perangkat dan mempermudah troubleshooting jaringan. Ada 7 lapisan OSI (dari atas ke bawah) sesuai urutan eksekusinya
7. Application: Antarmuka langsung ke aplikasi pengguna dan layanan jaringan. Contoh protokol: HTTP, FTP, SMTP.
6. Presentation: Mengatur format data, enkripsi, dan kompresi agar bisa dipahami sistem penerima. Contoh: SSL/TLS, JPEG.
5. Session: Membuka, mengelola, dan menutup sesi komunikasi antar perangkat. Contoh protokol: NetBIOS, SMB, RTP.
4. Transport: Memecah data jadi segmen, mengatur keandalan pengiriman, dan mengontrol aliran data. Contoh protokol: TCP, UDP.
3. Network: Menentukan jalur terbaik (routing) dan pengalamatan logis antar jaringan. Contoh: IP, ICMP, router.
2. Data Link: Mengatur akses media lokal, frame, dan pengalamatan fisik dalam satu jaringan lokal. Contoh: MAC address, Ethernet, switch.
1. Physical: Mengirimkan bit data mentah lewat media fisik seperti kabel atau sinyal nirkabel. Contoh: kabel jaringan, konektor, hub, sinyal Wi-Fi.

Dasar Pemrograman PHP
Konsep    Penerapan
Variabel            = Menyimpan nama dan alamat
Tipe data           = String dan integer
Output              = echo
Input               = Form HTML
POST                = Mengirim data formulir
Array               = Menampung data sementara
Percabangan         = Validasi input
Perulangan          = Menampilkan data pengunjung
Function            = Membuat fungsi penyimpanan
Include             = Memanggil file PHP lain