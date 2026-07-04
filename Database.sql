create database [Lapor_Cepat];
use database [Lapor_Cepat];
create table pengguna(
  id_user int auto_increment primary key,
  username varchar(50) not null,
  pass varchar(25) not null,
  nomor varchar(20) not null,
  alamat text
);
create table adminer(
  kecamatan varchar(25) PRIMARY KEY not null,
  pass varchar(20) not null,
  instansi varchar(20) not null
);
create table laporan(
  id_laporan int auto_increment primary key not null,
  id_user int ,
  FOREIGN KEY(id_user) REFERENCES pengguna(id_user),
  waktu text not null,
  tkp varchar(20) not null,
  FOREIGN KEY(tkp) REFERENCES adminer(kecamatan),
  koordinat text not null,
  dokumen text,
  keterangan text not null
)