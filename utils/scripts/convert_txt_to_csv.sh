#/bin/bash
SCRIPT_DIR=$( cd -- "$( dirname -- "${BASH_SOURCE[0]}" )" &> /dev/null && pwd )
echo $SCRIPT_DIR
filesPath="${SCRIPT_DIR}/../../cache/fomento_transit/*.txt"
for file in $filesPath
do
    mv "$file" "${file%.txt}.csv"
done