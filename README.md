### Credenciales:

```bash
DB_CONNECTION=pgsql
DB_HOST=pgsql
DB_PORT=5432
DB_DATABASE=efeservices
DB_USERNAME=root
DB_PASSWORD=password
```
## Crear respaldo:

```bash
sudo docker exec -it fermi-pgsql-1 rm -f /tmp/database.dump
```

```bash
sudo docker exec -it fermi-pgsql-1 bash
```

```bash
pg_dump -U root -d efeservices -Fc -f /tmp/database.dump
exit
```

```bash
sudo docker cp fermi-pgsql-1:/tmp/database.dump ./database.dump
```

## Insertar el respaldo en el sistema:

```bash
sudo docker exec -it fermi-pgsql-1 rm -f /tmp/database.dump
```

```bash
sudo docker exec -it fermi-pgsql-1 dropdb -U root efeservices
sudo docker exec -it fermi-pgsql-1 createdb -U root efeservices
```

```bash
sudo docker cp ./database.dump fermi-pgsql-1:/tmp/database.dump
sudo docker exec -it fermi-pgsql-1 pg_restore -U root -d efeservices -v /tmp/database.dump
```

## Insertar el respaldo prod en el sistema:

```bash
sudo docker exec -it fermi-pgsql-1 rm -f /tmp/database-prod.dump
```

```bash
sudo docker exec -it fermi-pgsql-1 dropdb -U root fermi
sudo docker exec -it fermi-pgsql-1 createdb -U root fermi
```

```bash
sudo docker cp ./database-prod.dump fermi-pgsql-1:/tmp/database-prod.dump
sudo docker exec -it fermi-pgsql-1 pg_restore -U root -d fermi -v /tmp/database-prod.dump
```

## Entrar al contenedor de laravel:

```bash
sudo docker exec -u 1000 -it fermi-laravel.test-1 bash
```
