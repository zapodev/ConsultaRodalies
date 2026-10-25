-- Busca las estaciones con transbordos en una línea
SELECT station_id, COUNT(*) as num_paradas
FROM stops 
WHERE station_id IN (
    SELECT station_id
    FROM stops 
    JOIN stations ON stations.id = stops.station_id 
    JOIN routes ON routes.id = stops.route_id 
    WHERE routes.id = '51T0005R4'
)
GROUP BY station_id
HAVING COUNT(station_id) > 2;