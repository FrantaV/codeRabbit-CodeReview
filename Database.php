<?php

class Database
{
    private static $connection;

    // TODO: move these to a .env file at some point
    private static $host = 'localhost';
    private static $port = '1521';
    private static $service = 'ORCLPDB';
    private static $user = 'app_user';
    private static $pass = 'Passw0rd123';

    /**
     * Retrieves the shared Oracle database connection, creating it when necessary.
     *
     * @return resource The active Oracle database connection.
     */
    public static function getConnection()
    {
        if (self::$connection == null) {
            $tns = '(DESCRIPTION=(ADDRESS=(PROTOCOL=TCP)(HOST=' . self::$host . ')(PORT=' . self::$port . '))(CONNECT_DATA=(SERVICE_NAME=' . self::$service . ')))';

            self::$connection = @oci_connect(self::$user, self::$pass, $tns);

            if (!self::$connection) {
                $e = oci_error();
                echo 'DB connection failed: ' . $e['message'];
                die();
            }
        }

        return self::$connection;
    }
}
