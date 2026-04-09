create database sistema_nomina;
use sistema_nomina;
create table `sistema_nomina` . `empleados`(
`id` INT NOT NULL AUTO_INCREMENT primary KEY,
`nombre` varchar(100) not null,
`apellido` varchar(100) not null,
`fechaIngreso` date not null,
`departamento` varchar(100) not null
);

insert into sistema_nomina.empleados(
`nombre`,
`apellido`,
`fechaIngreso`,
`departamento`
) values ('Michelle','Fernández', '2001-09-28' , 'Salud Pública');
insert into sistema_nomina.empleados(
`nombre`,
`apellido`,
`fechaIngreso`,
`departamento`
) values ('Dayana','Salas', '2015-01-31' , 'Enfermería');
insert into sistema_nomina.empleados(
`nombre`,
`apellido`,
`fechaIngreso`,
`departamento`
) values ('Rigoberto','Garcia', '2025-11-27' , 'Contabilidad');
insert into sistema_nomina.empleados(
`nombre`,
`apellido`,
`fechaIngreso`,
`departamento`
) values ('Laura','Fernández', '2019-05-24' , 'Trabajo Social');
insert into sistema_nomina.empleados(
`nombre`,
`apellido`,
`fechaIngreso`,
`departamento`
) values ('Silvia','Fernández', '2020-04-20' , 'Biosistemas');
insert into sistema_nomina.empleados(
`nombre`,
`apellido`,
`fechaIngreso`,
`departamento`
) values ('Maikol','Gamboa', '2026-03-15' , 'Informática');
insert into sistema_nomina.empleados(
`nombre`,
`apellido`,
`fechaIngreso`,
`departamento`
) values ('Annia','Castro', '1993-04-24' , 'Logistica');
insert into sistema_nomina.empleados(
`nombre`,
`apellido`,
`fechaIngreso`,
`departamento`
) values ('Marco','Salazar', '1993-04-24' , 'Producción');
insert into sistema_nomina.empleados(
`nombre`,
`apellido`,
`fechaIngreso`,
`departamento`
) values ('Karen','Barrantes', '2018-09-21' , 'Medicina');
insert into sistema_nomina.empleados(
`nombre`,
`apellido`,
`fechaIngreso`,
`departamento`
) values ('Allan','Matamoros', '2013-07-16' , 'Informática');

update empleados set nombre = 'Sofia' , apellido = 'Vega' , fechaIngreso = '2025-01-01' , departamento = 'Estadistica' where id= 2;
update empleados set nombre = 'Miguel' , apellido = 'Mora' , fechaIngreso = '2014-07-07' , departamento = 'Recursos humanos' where id= 3;
update empleados set fechaIngreso = '2026-02-01' where id= 2;


SELECT * FROM sistema_nomina.empleados;

