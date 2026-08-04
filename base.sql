CREATE TABLE IF NOT EXISTS perfil (
    id int primary key auto_increment,
    nombre varchar(50) not null,
    email varchar(100),
    clave VARCHAR (20) not null
);

CREATE TABLE IF NOT EXISTS condiciones (
    id int primary key auto_increment,
    perfil_id INT not null,
    condicion text not null,
    foreign key (perfil_id) references perfil(id)
);

CREATE TABLE IF NOT EXISTS recetas (
    id int primary key auto_increment,
    ingredientes text not null,
    condiciones int not null,
    foreign key (condicion_id) references condiciones(id)
);