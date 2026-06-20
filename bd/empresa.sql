drop database IF EXISTS empresa;
create database empresa;
use empresa;


create table cliente(
	id_cliente int(5) primary key auto_increment NOT NULL,
    Dni int(8) NOT NULL,
	nombre_cliente varchar(30) NOT NULL,
    apellido_cliente varchar(30) NOT NULL,
    telefono_cliente int(9) NOT NULL,
    direccion_cliente varchar(45) NOT NULL,
    fecha datetime NOT NULL DEFAULT current_timestamp()
);

create table categoria(
	id_categoria int(4) primary key auto_increment NOT NULL,
    nombre_categoria varchar(30) NOT NULL,
    ubicacion varchar(30) NOT NULL
);

create table usuario(
    id_usuario int(5) primary key auto_increment NOT NULL,
    nombre_usuario varchar(25) NOT NULL,
    apellido_usuario varchar(25) NOT NULL,
	apodo_usuario varchar(10) NOT NULL,
    clave varchar(11) NOT NULL,
    rol varchar(15) NOT NULL
);

create table proveedor(
	id_proveedor int(5) primary key auto_increment NOT NULL,
    ruc varchar(11) NOT NULL,
    nombre_proveedor varchar(40) NOT NULL,
    telefono_proveedor int(15) NOT NULL,
    direccion_proveedor varchar(40) NOT NULL,
    razon_proveedor varchar(10) NOT NULL,
    fecha datetime NOT NULL DEFAULT current_timestamp()
);

create table caja(
  id_caja int(5) primary key auto_increment NOT NULL,
  caja_nombre varchar(100) NOT NULL,
  caja_efectivo decimal(30,2) NOT NULL
);

create table producto(
	id_producto int(4) primary key auto_increment NOT NULL,
    codigo_producto varchar(6) NOT NULL,
    nombre_producto varchar(30) NOT NULL,
    descripcion varchar(100) NOT NULL,
    proveedor varchar(30) NOT NULL,
    categoria varchar(30) NOT NULL,
    stock int(6) NOT NULL,
    precio_compra int(6) NOT NULL,
    precio_venta int(6) NOT NULL,
    
    id_proveedor int(5),
    id_categoria int(4),
    fecha datetime NOT NULL DEFAULT current_timestamp(),
    foreign key (id_proveedor) references proveedor(id_proveedor),
    foreign key (id_categoria) references categoria(id_categoria)
);

create table venta(
	id_venta int(5) primary key auto_increment NOT NULL,
    nom_cliente varchar(20) NOT NULL,
    apell_cliente varchar(20) NOT NULL,
    usuario varchar(20) NOT NULL,
    total decimal(10,2) NOT NULL,
    pago_cliente decimal(10,2) NOT NULL,
    vuelto_cliente decimal(10,2) NOT NULL,
    id_cliente int(5),
    id_usuario int(5),
    id_caja int(5),
    fecha datetime NOT NULL DEFAULT current_timestamp(),
    foreign key (id_cliente) references cliente(id_cliente),
	foreign key (id_usuario) references usuario(id_usuario),
    foreign key (id_caja) references caja(id_caja)
);

CREATE TABLE detalle (
  id_detalle int(4) primary key auto_increment NOT NULL,
  producto varchar(20) NOT NULL,
  descripcion varchar(50) NOT NULL,
  precio decimal(10,2) NOT NULL,
  cantidad int(5) NOT NULL,
  importe decimal(10,2) NOT NULL,
  id_producto int(4) NOT NULL,
  id_venta int(5) NOT NULL,
  fecha datetime NOT NULL DEFAULT current_timestamp(),
  foreign key (id_producto) references producto(id_producto)
);

CREATE TABLE empresa (
  id_empresa int(2) NOT NULL,
  nombre_empresa varchar(90) NOT NULL,
  telefono_empresa varchar(20) NOT NULL,
  ruc_empresa varchar(11) NOT NULL,
  direccion_empresa varchar(100) NOT NULL,
  email_empresa varchar(50) NOT NULL,
  razon_empresa varchar(50) NOT NULL
);

INSERT INTO empresa (id_empresa, nombre_empresa, telefono_empresa, ruc_empresa,  direccion_empresa, email_empresa, razon_empresa) VALUES
(1, 'Constantine',  924409282, 10465162681, 'Jr. Ica 123, Huancayo ','Constantine@gmail.com', 'E.I.R.L.');

INSERT INTO usuario(id_usuario, nombre_usuario, apellido_usuario, apodo_usuario, clave, rol) VALUES (1,"Eucladiana","Paucar","EuPaucar","123","Administrador");
INSERT INTO usuario(id_usuario, nombre_usuario, apellido_usuario, apodo_usuario, clave, rol) VALUES (2,"Luis","Osorio","Lui03","123","Vendedor");

INSERT INTO caja (id_caja, caja_nombre, caja_efectivo) VALUES
(1, 'Caja Principal', '0.00');

INSERT INTO categoria (id_categoria,nombre_categoria,ubicacion) VALUES
(1,'polera capucha ','Mercaderes'),
(2,'Cuello Redondo','Mercaderes'),
(3,'Americana','Mercaderes'),
(4,'Joyer','Mercaderes'),
(5,'short','Mercaderes'),
(6,'polos','Mercaderes'),
(7,'polera cierre','Mercaderes'),
(8,'chalecos','Mercaderes'),
(9,'polera mujer','Mercaderes'),
(10,'C.R niño','Mercaderes'),
(11,'servicios','Mercaderes');


INSERT INTO proveedor (id_proveedor, ruc, nombre_proveedor, telefono_proveedor, direccion_proveedor, razon_proveedor)
VALUES
(1, 12345678901, 'Proveedor A', 987654321, 'Calle 123, Ciudad A', 'E.I.R.L.'),
(2, 23456789012, 'Proveedor B', 876543210, 'Avenida XYZ, Ciudad B', 'S.A.C.'),
(3, 34567890123, 'Proveedor C', 765432109, 'Calle ABC, Ciudad C', 'S.A.'),
(4, 45678901234, 'Proveedor D', 654321098, 'Avenida LMN, Ciudad D', 'E.I.R.L'),
(5, 56789012345, 'Proveedor E', 543210987, 'Calle XYZ, Ciudad E', 'S.A.C.'),
(6, 67890123456, 'Proveedor F', 432109876, 'Avenida PQR, Ciudad F', 'S.A.'),
(7, 78901234567, 'Proveedor G', 321098765, 'Calle LMN, Ciudad G', 'E.I.R.L'),
(8, 89012345678, 'Proveedor H', 210987654, 'Avenida RST, Ciudad H', 'S.A.'),
(9, 90123456789, 'Proveedor I', 109876543, 'Calle UVW, Ciudad I', 'S.A.C.'),
(10, 12345678901, 'Proveedor J', 987654321, 'Avenida XYZ, Ciudad J', 'E.I.R.L');


-- Insertar 10 registros ficticios en la tabla cliente
INSERT INTO cliente (Dni, nombre_cliente, apellido_cliente, telefono_cliente, direccion_cliente)
VALUES
(12345678, 'Juan', 'Gomez', 987654321, 'Calle 123, Ciudad A'),
(87654321, 'Maria', 'Rodriguez', 654321987, 'Avenida XYZ, Ciudad B'),
(23456789, 'Carlos', 'Martinez', 123456789, 'Calle ABC, Ciudad C'),
(98765432, 'Ana', 'Lopez', 321654987, 'Avenida 456, Ciudad A'),
(34567890, 'Pedro', 'Fernandez', 789456123, 'Calle DEF, Ciudad B'),
(65432109, 'Laura', 'Perez', 159487263, 'Avenida GHI, Ciudad C'),
(10987654, 'Roberto', 'Sanchez', 753198642, 'Calle JKL, Ciudad A'),
(21098765, 'Sofia', 'Garcia', 246813579, 'Avenida MNO, Ciudad B'),
(54321098, 'Alejandro', 'Diaz', 369852147, 'Calle PQR, Ciudad C'),
(87654321, 'Elena', 'Jimenez', 852147963, 'Avenida STU, Ciudad A');

INSERT INTO producto (id_producto, codigo_producto, nombre_producto, descripcion, proveedor, categoria, stock, precio_compra, precio_venta, id_proveedor, id_categoria, fecha) 
VALUES
(1, 'PC001', 'polera capucha', 'Color Entero', 'Proveedor B', 'Cuello Redondo', 50, 15, 25, 2, 2, '2024-02-02 14:03:53'),
(2, 'PC001', 'polera capucha', 'Estampado ', 'Proveedor C', 'Americana', 30, 30, 50, 3, 3, '2024-02-02 14:03:53'),
(3, 'PC001', 'polera cierre', 'Color Entero', 'Proveedor C', 'polera mujer', 20, 40, 70, 3, 9, '2024-02-02 14:03:53'),
(4, 'JKL004', 'Americana', '', 'Proveedor A', 'polera capucha ', 25, 50, 80, 1, 1, '2024-02-02 14:03:53'),
(5, 'MNO005', 'Joyer', 'Bufanda de lana gris', 'Proveedor B', 'Cuello Redondo', 40, 10, 20, 2, 2, '2024-02-02 14:03:53'),
(6, 'PQR006', 'servicios', 'Gorra estilo snapback negra', 'Proveedor C', 'Cuello Redondo', 60, 8, 15, 3, 2, '2024-02-02 14:03:53'),
(7, 'STU007', 'Americana', '', 'Proveedor A', 'polos', 15, 70, 120, 1, 6, '2024-02-02 14:03:53'),
(8, 'VWX008', 'Joyer', 'Color Entero', 'Proveedor B', 'polera cierre', 100, 5, 10, 2, 7, '2024-02-02 14:03:53'),
(9, 'YZA009', 'chalecos', 'Suéter de lana tejida', 'Proveedor F', 'servicios', 35, 25, 40, 6, 11, '2024-02-02 14:03:53'),
(10, 'BCD010', 'Short', 'Franela', 'Proveedor J', 'chalecos', 18, 20, 35, 10, 8, '2024-02-02 14:03:53'),
(11, 'BCD010', 'Short', 'Deportivo', 'Proveedor B', 'short', 18, 20, 35, 2, 5, '2024-02-02 14:03:53');
