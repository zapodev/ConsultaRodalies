#/bin/bash
SCRIPT_DIR=$( cd -- "$( dirname -- "${BASH_SOURCE[0]}" )" &> /dev/null && pwd )
echo $SCRIPT_DIR

filesDir="${SCRIPT_DIR}/../../../cache/fomento_transit"
filesPath="${filesDir}/*.txt"

if [ ! -d "$filesDir" ]; then
    mkdir $filesDir
fi

for file in $filesPath
do
    mv "$file" "${file%.txt}.csv"
done
