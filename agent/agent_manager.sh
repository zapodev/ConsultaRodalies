readonly SCRIPT_PATH="$(dirname $0)"
readonly SERVICE_NAME="consulta-rodalies-agent"
readonly AGENT_DIR=$(pwd)
readonly AGENT_PATH="$(pwd)/agent.sh"
readonly SERVICE_DIR="/etc/systemd/system/"
exit=false

if [ "$EUID" -ne 0 ]; then
    echo "ATENCION: Este archivo necesita permisos de administrador"
    sudo bash "$0" "$@"
    exit $?
fi

# Comprueba que curl esté instalado en el equipo
if !(command -v curl >/dev/null 2>&1); then
    echo 'La herramienta "curl" no está instalada en el equipo.'
    echo 'Para continuar, instale "curl" con su gestor de paquetes correspondiente (apt, dnf, pacman, etc.) y vuelva a ejecutar el instalador.'
    exit
fi

# Función que activa el agente
activate_agent() {
# Crea el servicio
cat > /etc/systemd/system/$SERVICE_NAME.service <<-END
[Unit]
Description=Servicio que ejecuta el agente cada 1 minuto
After=network.target

[Service]
Type=oneshot
ExecStart=$AGENT_PATH

[Install]
WantedBy=multi-user.target
END

# Crea el timer para el servicio
cat > /etc/systemd/system/$SERVICE_NAME.timer <<-END
[Unit]
Description=Temporizador para $SERVICE_NAME
Requires=$SERVICE_NAME.service

[Timer]
OnCalendar=*-*-* *:*:00,50
Persistent=true

[Install]
WantedBy=timers.target
END

# Habilita el servicio y el timer
systemctl enable $SERVICE_NAME.service | systemctl enable $SERVICE_NAME.timer

# Inicia el timer
systemctl start $SERVICE_NAME.timer
}

# Función que desactiva el agente
desactivate_agent() {
serviceFiles=( "$SERVICE_NAME.timer" "$SERVICE_NAME.service" )
# Detiene el timer y el servicio
for serviceFile in "${serviceFiles[@]}"; do
    systemctl stop $serviceFile
    systemctl disable $serviceFile
done

# Elimina el timer y servicio
serviceFilesPath=( "$SERVICE_DIR$SERVICE_NAME.timer" "$SERVICE_DIR$SERVICE_NAME.service" )
nFilesToDelete=${#serviceFilesPath[@]}
nDeletedFiles=0
for file in "${serviceFilesPath[@]}"; do
    if [ -f "$file" ]; then
        rm "$file"
        ((nDeletedFiles++))
    fi
done

# Si no se han eliminado todos los archivos, cerrará el programa
if [ $nFilesToDelete -ne $nDeletedFiles ]; then
    echo "Solo se han eliminado $nDeletedFiles de $nFilesToDelete, no se borrarán los directorios"
fi

# Recarga la configuración de Systemd
systemctl daemon-reload

}

# Texto del menú
menu="AGENT MANAGER\n
1. Activar agente\n
2. Desactivar Agente\n
3. Salir"

# Bucle que despliega el menu
while [ $exit != true ]
do
    clear
    echo -e $menu
    if [[ $option == "1" ]]; then
        activate_agent
    elif [[ "$option" == "2" ]]; then
        desactivate_agent
    elif [[ "$option" == "3" ]]; then
        clear
        exit
    else
       echo "Elige una opción"
    fi
    read -p ">> " option
    echo $option
done
