-- Datos adicionales (volumen) para el sistema de aerolínea

USE backend_mvc;

-- Aeropuertos extra (INSERT IGNORE para evitar duplicados si ya existen)
INSERT IGNORE INTO aeropuertos (codigo_iata,nombre,ciudad,pais) VALUES
('CLO','Alfonso Bonilla Aragón','Cali','Colombia'),
('BAQ','Ernesto Cortissoz','Barranquilla','Colombia'),
('BGA','Palonegro','Bucaramanga','Colombia'),
('PEI','Matecaña','Pereira','Colombia'),
('SMR','Simón Bolívar','Santa Marta','Colombia'),
('PSO','Antonio Nariño','Pasto','Colombia'),
('MTR','Los Garzones','Montería','Colombia'),
('NVA','Benito Salas','Neiva','Colombia'),
('CUC','Camilo Daza','Cúcuta','Colombia'),
('IBE','Perales','Ibagué','Colombia');

-- Aviones extra
INSERT IGNORE INTO aviones (matricula,modelo,asientos) VALUES
('HK-303','Airbus A319',144),
('HK-404','Boeing 737-700',149),
('HK-505','Airbus A321',220),
('HK-606','Embraer 190',100),
('HK-707','ATR 72-600',70),
('HK-808','Boeing 737 MAX 8',189),
('HK-909','Airbus A320neo',186);

-- Vuelos extra (rutas variadas en fechas futuras). Usamos subconsultas para referenciar IDs por código.
-- Día 2025-10-05
INSERT IGNORE INTO vuelos (codigo,origen_id,destino_id,avion_id,salida,llegada,precio,cupo_total,cupo_disponible,estado)
SELECT 'AV3001', ao.id, ad.id, av.id, '2025-10-05 06:00:00','2025-10-05 07:10:00', 230000, 149, 149, 'programado'
FROM aeropuertos ao, aeropuertos ad, aviones av
WHERE ao.codigo_iata='BOG' AND ad.codigo_iata='MDE' AND av.matricula='HK-404';

INSERT IGNORE INTO vuelos (codigo,origen_id,destino_id,avion_id,salida,llegada,precio,cupo_total,cupo_disponible,estado)
SELECT 'AV3002', ao.id, ad.id, av.id, '2025-10-05 07:30:00','2025-10-05 08:25:00', 220000, 144, 144, 'programado'
FROM aeropuertos ao, aeropuertos ad, aviones av
WHERE ao.codigo_iata='MDE' AND ad.codigo_iata='BOG' AND av.matricula='HK-303';

INSERT IGNORE INTO vuelos (codigo,origen_id,destino_id,avion_id,salida,llegada,precio,cupo_total,cupo_disponible,estado)
SELECT 'AV3003', ao.id, ad.id, av.id, '2025-10-05 09:00:00','2025-10-05 10:20:00', 280000, 186, 186, 'programado'
FROM aeropuertos ao, aeropuertos ad, aviones av
WHERE ao.codigo_iata='BOG' AND ad.codigo_iata='CTG' AND av.matricula='HK-909';

INSERT IGNORE INTO vuelos (codigo,origen_id,destino_id,avion_id,salida,llegada,precio,cupo_total,cupo_disponible,estado)
SELECT 'AV3004', ao.id, ad.id, av.id, '2025-10-05 11:00:00','2025-10-05 12:00:00', 190000, 100, 100, 'programado'
FROM aeropuertos ao, aeropuertos ad, aviones av
WHERE ao.codigo_iata='PEI' AND ad.codigo_iata='BOG' AND av.matricula='HK-606';

-- Día 2025-10-06
INSERT IGNORE INTO vuelos (codigo,origen_id,destino_id,avion_id,salida,llegada,precio,cupo_total,cupo_disponible,estado)
SELECT 'AV3005', ao.id, ad.id, av.id, '2025-10-06 06:30:00','2025-10-06 07:40:00', 210000, 149, 149, 'programado'
FROM aeropuertos ao, aeropuertos ad, aviones av
WHERE ao.codigo_iata='BOG' AND ad.codigo_iata='BAQ' AND av.matricula='HK-404';

INSERT IGNORE INTO vuelos (codigo,origen_id,destino_id,avion_id,salida,llegada,precio,cupo_total,cupo_disponible,estado)
SELECT 'AV3006', ao.id, ad.id, av.id, '2025-10-06 07:50:00','2025-10-06 09:10:00', 260000, 220, 220, 'programado'
FROM aeropuertos ao, aeropuertos ad, aviones av
WHERE ao.codigo_iata='CTG' AND ad.codigo_iata='BOG' AND av.matricula='HK-505';

INSERT IGNORE INTO vuelos (codigo,origen_id,destino_id,avion_id,salida,llegada,precio,cupo_total,cupo_disponible,estado)
SELECT 'AV3007', ao.id, ad.id, av.id, '2025-10-06 10:00:00','2025-10-06 11:20:00', 240000, 186, 186, 'programado'
FROM aeropuertos ao, aeropuertos ad, aviones av
WHERE ao.codigo_iata='SMR' AND ad.codigo_iata='BOG' AND av.matricula='HK-909';

INSERT IGNORE INTO vuelos (codigo,origen_id,destino_id,avion_id,salida,llegada,precio,cupo_total,cupo_disponible,estado)
SELECT 'AV3008', ao.id, ad.id, av.id, '2025-10-06 12:00:00','2025-10-06 13:05:00', 200000, 144, 144, 'programado'
FROM aeropuertos ao, aeropuertos ad, aviones av
WHERE ao.codigo_iata='BGA' AND ad.codigo_iata='BOG' AND av.matricula='HK-303';

-- Día 2025-10-07
INSERT IGNORE INTO vuelos (codigo,origen_id,destino_id,avion_id,salida,llegada,precio,cupo_total,cupo_disponible,estado)
SELECT 'AV3009', ao.id, ad.id, av.id, '2025-10-07 06:00:00','2025-10-07 07:10:00', 230000, 149, 149, 'programado'
FROM aeropuertos ao, aeropuertos ad, aviones av
WHERE ao.codigo_iata='BOG' AND ad.codigo_iata='PEI' AND av.matricula='HK-404';

INSERT IGNORE INTO vuelos (codigo,origen_id,destino_id,avion_id,salida,llegada,precio,cupo_total,cupo_disponible,estado)
SELECT 'AV3010', ao.id, ad.id, av.id, '2025-10-07 08:00:00','2025-10-07 09:30:00', 275000, 186, 186, 'programado'
FROM aeropuertos ao, aeropuertos ad, aviones av
WHERE ao.codigo_iata='MDE' AND ad.codigo_iata='CTG' AND av.matricula='HK-909';

INSERT IGNORE INTO vuelos (codigo,origen_id,destino_id,avion_id,salida,llegada,precio,cupo_total,cupo_disponible,estado)
SELECT 'AV3011', ao.id, ad.id, av.id, '2025-10-07 10:30:00','2025-10-07 11:40:00', 215000, 100, 100, 'programado'
FROM aeropuertos ao, aeropuertos ad, aviones av
WHERE ao.codigo_iata='NVA' AND ad.codigo_iata='BOG' AND av.matricula='HK-606';

INSERT IGNORE INTO vuelos (codigo,origen_id,destino_id,avion_id,salida,llegada,precio,cupo_total,cupo_disponible,estado)
SELECT 'AV3012', ao.id, ad.id, av.id, '2025-10-07 13:00:00','2025-10-07 14:15:00', 205000, 144, 144, 'programado'
FROM aeropuertos ao, aeropuertos ad, aviones av
WHERE ao.codigo_iata='BOG' AND ad.codigo_iata='CUC' AND av.matricula='HK-303';

-- Día 2025-10-08
INSERT IGNORE INTO vuelos (codigo,origen_id,destino_id,avion_id,salida,llegada,precio,cupo_total,cupo_disponible,estado)
SELECT 'AV3013', ao.id, ad.id, av.id, '2025-10-08 06:20:00','2025-10-08 07:30:00', 230000, 149, 149, 'programado'
FROM aeropuertos ao, aeropuertos ad, aviones av
WHERE ao.codigo_iata='BOG' AND ad.codigo_iata='SMR' AND av.matricula='HK-404';

INSERT IGNORE INTO vuelos (codigo,origen_id,destino_id,avion_id,salida,llegada,precio,cupo_total,cupo_disponible,estado)
SELECT 'AV3014', ao.id, ad.id, av.id, '2025-10-08 08:10:00','2025-10-08 09:20:00', 240000, 144, 144, 'programado'
FROM aeropuertos ao, aeropuertos ad, aviones av
WHERE ao.codigo_iata='BOG' AND ad.codigo_iata='BGA' AND av.matricula='HK-303';

INSERT IGNORE INTO vuelos (codigo,origen_id,destino_id,avion_id,salida,llegada,precio,cupo_total,cupo_disponible,estado)
SELECT 'AV3015', ao.id, ad.id, av.id, '2025-10-08 12:00:00','2025-10-08 13:40:00', 300000, 220, 220, 'programado'
FROM aeropuertos ao, aeropuertos ad, aviones av
WHERE ao.codigo_iata='CTG' AND ad.codigo_iata='MDE' AND av.matricula='HK-505';

INSERT IGNORE INTO vuelos (codigo,origen_id,destino_id,avion_id,salida,llegada,precio,cupo_total,cupo_disponible,estado)
SELECT 'AV3016', ao.id, ad.id, av.id, '2025-10-08 15:00:00','2025-10-08 16:05:00', 200000, 70, 70, 'programado'
FROM aeropuertos ao, aeropuertos ad, aviones av
WHERE ao.codigo_iata='IBE' AND ad.codigo_iata='BOG' AND av.matricula='HK-707';

-- Día 2025-10-09
INSERT IGNORE INTO vuelos (codigo,origen_id,destino_id,avion_id,salida,llegada,precio,cupo_total,cupo_disponible,estado)
SELECT 'AV3017', ao.id, ad.id, av.id, '2025-10-09 06:00:00','2025-10-09 07:10:00', 230000, 149, 149, 'programado'
FROM aeropuertos ao, aeropuertos ad, aviones av
WHERE ao.codigo_iata='BOG' AND ad.codigo_iata='CLO' AND av.matricula='HK-404';

INSERT IGNORE INTO vuelos (codigo,origen_id,destino_id,avion_id,salida,llegada,precio,cupo_total,cupo_disponible,estado)
SELECT 'AV3018', ao.id, ad.id, av.id, '2025-10-09 09:00:00','2025-10-09 10:15:00', 240000, 186, 186, 'programado'
FROM aeropuertos ao, aeropuertos ad, aviones av
WHERE ao.codigo_iata='CLO' AND ad.codigo_iata='BOG' AND av.matricula='HK-909';

INSERT IGNORE INTO vuelos (codigo,origen_id,destino_id,avion_id,salida,llegada,precio,cupo_total,cupo_disponible,estado)
SELECT 'AV3019', ao.id, ad.id, av.id, '2025-10-09 11:00:00','2025-10-09 12:20:00', 250000, 149, 149, 'programado'
FROM aeropuertos ao, aeropuertos ad, aviones av
WHERE ao.codigo_iata='BAQ' AND ad.codigo_iata='BOG' AND av.matricula='HK-404';

INSERT IGNORE INTO vuelos (codigo,origen_id,destino_id,avion_id,salida,llegada,precio,cupo_total,cupo_disponible,estado)
SELECT 'AV3020', ao.id, ad.id, av.id, '2025-10-09 14:00:00','2025-10-09 15:15:00', 210000, 100, 100, 'programado'
FROM aeropuertos ao, aeropuertos ad, aviones av
WHERE ao.codigo_iata='BOG' AND ad.codigo_iata='PSO' AND av.matricula='HK-606';

-- Día 2025-10-10
INSERT IGNORE INTO vuelos (codigo,origen_id,destino_id,avion_id,salida,llegada,precio,cupo_total,cupo_disponible,estado)
SELECT 'AV3021', ao.id, ad.id, av.id, '2025-10-10 07:00:00','2025-10-10 08:15:00', 235000, 149, 149, 'programado'
FROM aeropuertos ao, aeropuertos ad, aviones av
WHERE ao.codigo_iata='BOG' AND ad.codigo_iata='SMR' AND av.matricula='HK-404';

INSERT IGNORE INTO vuelos (codigo,origen_id,destino_id,avion_id,salida,llegada,precio,cupo_total,cupo_disponible,estado)
SELECT 'AV3022', ao.id, ad.id, av.id, '2025-10-10 09:30:00','2025-10-10 10:40:00', 245000, 144, 144, 'programado'
FROM aeropuertos ao, aeropuertos ad, aviones av
WHERE ao.codigo_iata='BOG' AND ad.codigo_iata='BGA' AND av.matricula='HK-303';

INSERT IGNORE INTO vuelos (codigo,origen_id,destino_id,avion_id,salida,llegada,precio,cupo_total,cupo_disponible,estado)
SELECT 'AV3023', ao.id, ad.id, av.id, '2025-10-10 12:00:00','2025-10-10 13:20:00', 255000, 186, 186, 'programado'
FROM aeropuertos ao, aeropuertos ad, aviones av
WHERE ao.codigo_iata='BOG' AND ad.codigo_iata='PEI' AND av.matricula='HK-909';

INSERT IGNORE INTO vuelos (codigo,origen_id,destino_id,avion_id,salida,llegada,precio,cupo_total,cupo_disponible,estado)
SELECT 'AV3024', ao.id, ad.id, av.id, '2025-10-10 15:30:00','2025-10-10 16:45:00', 265000, 144, 144, 'programado'
FROM aeropuertos ao, aeropuertos ad, aviones av
WHERE ao.codigo_iata='BOG' AND ad.codigo_iata='NVA' AND av.matricula='HK-303';
