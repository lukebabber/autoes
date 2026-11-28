-- 10

create table cliente(
	dni char(9) not null primary key,
	nombre varchar(20) not null,
    apellido varchar(40) not null,
	email varchar(30) unique not null,
    contrasena varchar(255) not null,
    sexo enum("hombre", "mujer") not null,
    pretende_comprar varchar(40) not null
);

create table tipo(
	id int(4) primary key,
    name varchar(60) unique not null
);

create table vehiculo(
	id int(4) primary key not null,
    nombre varchar(40) not null,
    año int(4) not null,
    coste decimal(10,2) not null,
    type_id int(4) not null,
    constraint vehiculo_FK foreign key(type_id) references tipo(id) on delete cascade on update cascade
    
);

create table trabajador(
	id int(4) primary key not null,
    nombre varchar(40) not null,
    type_id int(4) not null,
    dia_contracto date not null,
    salario decimal(10,2) not null,
    constraint trabajador_FK foreign key(type_id) references tipo(id) on delete cascade on update cascade
);

create TRIGGER clientes_insert AFTER INSERT on cliente FOR EACH row 
INSERT INTO cliente_backup (cliente_backup.dni, cliente_backup.nombre, cliente_backup.apellido, cliente_backup.insertado) VALUES(new.dni, new.nombre, new.apellido, now())

create TRIGGER borrado_cliente AFTER delete on cliente FOR EACH row 
INSERT INTO cliente_bajada(cliente_bajada.dni, cliente_bajada.nombre, cliente_bajada.apillido, cliente_bajada.actualizacion) VALUES (old.dni, old.nombre, old.apellido, now());

create TRIGGER Actualiza_cliente BEFORE update on cliente FOR EACH row 
INSERT INTO cliente_actualizo(cliente_actualizo.dni, cliente_actualizo.nombre, cliente_actualizo.apillido, cliente_actualizo.actualizacion) VALUES (old.dni, old.nombre, old.apellido, now());


CREATE PROCEDURE clientes_hombre()
SELECT * FROM cliente WHERE sexo = "hombre"

CREATE PROCEDURE clientes_actualizo(N_sexo enum("hombre", "mujer") dni varchar(9))
UPDATE cliente set sexo=N_sexo WHERE cliente.dni=dni

DELIMITER $$
	CREATE PROCEDURE cantidad_sexo(sexo ENUM("hombre", "mujer"))
    	BEGIN
        	DECLARE cantidad int;
            SELECT COUNT(*) INTO cantidad FROM cliente where cliente.sexo = sexo;
            SELECT cantidad;
        END;$$
DELIMITER ;

CREATE VIEW clientes_mujer AS
SELECT * FROM cliente WHERE cliente.sexo="mujer"