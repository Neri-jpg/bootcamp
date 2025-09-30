-- INSERT
INSERT INTO Soldados (Nombre, Rango, Edad) VALUES ('Hector', 'Capitan', 35);

-- SELECT
SELECT * FROM Soldados;

-- UPDATE
UPDATE Soldados SET Rango = 'General' WHERE Id = 1;

-- DELETE
DELETE FROM Soldados WHERE Id = 1;


/*----------------------------------------------------------------*/

--INSERT ejercito (id, nombre, daño) VALUES (1, 'Cabrera', 100);

--SELECT * FROM Soldados;

--UPDATE Soldados SET daño = 150 WHERE id = 1;

--DELETE FROM Soldados WHERE id = 1;



--INSERT ejercito (, nombre, daño) VALUES (Chucho', 50);

--SELECT * FROM Soldados;

--UPDATE Soldados SET daño = 200 WHERE id = 2;

--DELETE FROM Soldados WHERE id = 2;



INSERT ejercito (nombre, daño) VALUES ('Edwin', 250);

SELECT * FROM Soldados;

UPDATE Soldados SET daño = 300 WHERE id = 3;

DELETE FROM Soldados WHERE id = 3;
