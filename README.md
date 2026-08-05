# To-Do List API

REST API To-Do List dibangun dengan Laravel, dilengkapi autentikasi (Sanctum), 
kategori, deadline & reminder otomatis via email, serta arsitektur 
Repository-Service pattern.

## Fitur
- Autentikasi (register, login, logout) dengan Laravel Sanctum
- CRUD Todo dengan kategori, tanggal, dan deadline
- Activity log otomatis (Event & Listener)
- Reminder deadline via email (Job & Queue)
- Scheduled command untuk cek deadline harian

## Tech Stack
- Laravel
- MySQL
- Laravel Sanctum (autentikasi)