CREATE TABLE `sistema_nomina` .`salarios`(
`id_salario` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
`anio` INT NOT NULL,
`mes` INT NOT NULL,
`id_empleado` INT NOT NULL,
`salario_reportado` DECIMAL(10, 2) NOT NULL,
CONSTRAINT `fk_empleado_salario` FOREIGN KEY (`id_empleado`) REFERENCES `empleados`(`id`) ON DELETE CASCADE
);

-- en orden para cada persona, considero desde diciembre hasta ahorita abril (si estaban desde diciembre)
INSERT INTO salarios (anio, mes, id_empleado, salario_reportado) VALUES 
(2025, 12, 1, 850000), (2026, 1, 1, 850000), (2026, 2, 1, 850000), (2026, 3, 1, 850000), (2026, 4, 1, 850000);

INSERT INTO salarios (anio, mes, id_empleado, salario_reportado) VALUES 
(2026, 2, 2, 650000), (2026, 3, 2, 650000), (2026, 4, 2, 650000);

INSERT INTO salarios (anio, mes, id_empleado, salario_reportado) VALUES 
(2025, 12, 3, 530000), (2026, 1, 3, 53000), (2026, 2, 3, 530000), (2026, 3, 3, 540000), (2026, 4, 3, 540000);

INSERT INTO salarios (anio, mes, id_empleado, salario_reportado) VALUES 
(2025, 12, 4, 830000), (2026, 1, 4, 830000), (2026, 2, 4, 830000), (2026, 3, 4, 830000), (2026, 4, 4, 830000);

INSERT INTO salarios (anio, mes, id_empleado, salario_reportado) VALUES 
(2025, 12, 5, 1200000), (2026, 1, 5, 1200000), (2026, 2, 5, 1200000), (2026, 3, 5, 1200000), (2026, 4, 5, 1200000);

INSERT INTO salarios (anio, mes, id_empleado, salario_reportado) VALUES 
(2025, 12, 6, 615000), (2026, 1, 6, 615000), (2026, 2, 6, 615000), (2026, 3, 6, 654000), (2026, 4, 6, 654000);

INSERT INTO salarios (anio, mes, id_empleado, salario_reportado) VALUES 
(2025, 12, 7, 1450000), (2026, 1, 7, 1450000), (2026, 2, 7, 1450000), (2026, 3, 7, 1550000), (2026, 4, 7, 1550000);

INSERT INTO salarios (anio, mes, id_empleado, salario_reportado) VALUES 
(2026, 3, 8, 300000), (2026, 4, 8, 600000);

INSERT INTO salarios (anio, mes, id_empleado, salario_reportado) VALUES 
(2025, 12, 9, 1500000), (2026, 1, 9, 1550000), (2026, 2, 9, 1550000), (2026, 3, 9, 1550000), (2026, 4, 9, 1550000);

INSERT INTO salarios (anio, mes, id_empleado, salario_reportado) VALUES 
(2025, 12, 10, 1400000), (2026, 1, 10, 1450000), (2026, 2, 10, 1450000), (2026, 3, 10, 1450000), (2026, 4, 10, 1450000);

INSERT INTO salarios (anio, mes, id_empleado, salario_reportado) VALUES 
(2025, 12, 11, 1970000), (2026, 1, 11, 2070000), (2026, 2, 11, 2070000), (2026, 3, 11, 2070000), (2026, 4, 11, 2100000);

INSERT INTO salarios (anio, mes, id_empleado, salario_reportado) VALUES 
(2025, 12, 12, 1200000), (2026, 1, 12, 1200000), (2026, 2, 12, 1200000), (2026, 3, 12, 1200000), (2026, 4, 12, 1200000);

SELECT * FROM sistema_nomina.salarios;

