#/bin/bash
SCRIPT_DIR=$( cd -- "$( dirname -- "${BASH_SOURCE[0]}" )" &> /dev/null && pwd )
echo $SCRIPT_DIR

filesDir="${SCRIPT_DIR}/../../../cache/fomento_transit"
filePath="${filesDir}/trips.csv"

echo $filePath

sed -i 's/[[:blank:]]//g' ${filePath}
