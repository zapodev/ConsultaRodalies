DROP TABLE IF EXISTS calendar;
CREATE TABLE IF NOT EXISTS calendar(
    service_id PRIMARY KEY,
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
