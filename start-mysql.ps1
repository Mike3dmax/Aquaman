$iniPath = "$env:TEMP\mysql.ini"
@"
[mysqld]
basedir=C:/Program Files/MySQL/MySQL Server 8.4
datadir=C:/ProgramData/MySQL/MySQL Server 8.4/Data
port=3306
"@ | Set-Content $iniPath -Force
$bin = "C:\PROGRA~1\MySQL\MYSQLS~1.4\bin"
Start-Process -FilePath "$bin\mysqld.exe" -ArgumentList "--defaults-file=$iniPath" -WindowStyle Hidden
