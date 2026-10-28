DROP TABLE IF EXISTS trips;
CREATE TABLE IF NOT EXISTS trips(
    route_id,
    service_id,
    trip_id PRIMARY KEY,
    trip_headsign,
    wheelchair_accessible,
    block_id,
    shape_id,
    FOREIGN KEY (route_id) REFERENCES routes (id),
    FOREIGN KEY (service_id) REFERENCES calendar (service_id)
);

.mode csv
.import --skip 1 '../../../cache/fomento_transit/trips.csv' trips
