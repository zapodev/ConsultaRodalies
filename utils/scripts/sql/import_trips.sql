DELETE FROM trips;
CREATE TABLE IF NOT EXISTS trips(
    route_id,
    service_id,
    trip_id,
    trip_headsign,
    wheelchair_accessible,
    block_id,
    shape_id);

.mode csv
.import --skip 1 '../../../cache/fomento_transit/trips.csv' trips
