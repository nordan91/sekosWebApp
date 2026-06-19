flowchart TD
%% Main Waterfall Flow
A["Requirements Analysis<br>(Analisis Kebutuhan)"] --> B["System Design<br>(Perancangan Sistem)"]
B --> C["Implementation<br>(Implementasi / Coding)"]
C --> D["Testing<br>(Pengujian Sistem)"]
D --> E["Deployment<br>(Penerapan / Rilis)"]
E --> F["Maintenance<br>(Pemeliharaan)"]

    %% Invisible Spacers to create cascading effect
    s21[ ]:::invisible --> B

    s31[ ]:::invisible --> s32[ ]:::invisible --> C

    s41[ ]:::invisible --> s42[ ]:::invisible --> s43[ ]:::invisible --> D

    s51[ ]:::invisible --> s52[ ]:::invisible --> s53[ ]:::invisible --> s54[ ]:::invisible --> E

    s61[ ]:::invisible --> s62[ ]:::invisible --> s63[ ]:::invisible --> s64[ ]:::invisible --> s65[ ]:::invisible --> F

    %% Styles for main nodes
    style A fill:#2563eb,stroke:#1d4ed8,stroke-width:2px,color:#fff
    style B fill:#2563eb,stroke:#1d4ed8,stroke-width:2px,color:#fff
    style C fill:#2563eb,stroke:#1d4ed8,stroke-width:2px,color:#fff
    style D fill:#2563eb,stroke:#1d4ed8,stroke-width:2px,color:#fff
    style E fill:#2563eb,stroke:#1d4ed8,stroke-width:2px,color:#fff
    style F fill:#2563eb,stroke:#1d4ed8,stroke-width:2px,color:#fff

    %% Invisible class and link styles
    classDef invisible fill:none,stroke:none,color:none;
    linkStyle 5,6,7,8,9,10,11,12,13,14,15,16,17,18,19 stroke:none,stroke-width:0px;

Use Case Guest:
@startuml
left to right direction
skinparam packageStyle rectangle
skinparam actor {
BackgroundColor<<Guest>> #f59e0b
BorderColor<<Guest>> #d97706
FontColor<<Guest>> #000000
}

actor "Pengunjung\n(Guest)" as Guest <<Guest>>

rectangle "Sistem SekosWeb (Sisi Pengunjung)" {
usecase "Registrasi Akun" as UC1
usecase "Login" as UC2
usecase "Lihat Halaman Utama" as UC14
usecase "Lihat Detail Resep Publik" as UC15
}

Guest --> UC1
Guest --> UC2
Guest --> UC14
Guest --> UC15
@enduml

Use Case User:
