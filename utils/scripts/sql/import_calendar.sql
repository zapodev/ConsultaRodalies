DELETE FROM calendar;
CREATE TABLE IF NOT EXISTS calendar(
    service_id,
    monday,
    tuesday,
    wednesday,
    thursday,
    friday,
    saturday,
    sunday,
    start_date,
    end_date);

.mode csv
.import --skip 1 '../../../cache/fomento_transit/calendar.csv' calendar
