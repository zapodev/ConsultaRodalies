DROP TABLE IF EXISTS stop_times;
CREATE TABLE IF NOT EXISTS stop_times(
    trip_id,
    arrival_time,
    departure_time,
    stop_id,
    stop_sequence,
    FOREIGN KEY (trip_id) REFERENCES trips (trip_id),
    FOREIGN KEY (stop_id) REFERENCES stops (id)
);

.mode csv
/*
La ubicación es relativa al script de PHP que ejecuta la sentencia.
En este caso, es ../php/updateCache.php
*/
.import --skip 1 '../../../cache/fomento_transit/stop_times.csv' stop_times
