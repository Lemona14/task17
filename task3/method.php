<?php

class Session
{
    private static function start()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function set($key, $value)
    {
        self::start();
        $_SESSION[$key] = $value;
    }

    public static function get($key)
    {
        self::start();
        return $_SESSION[$key] ?? null;
    }

    public static function check($key)
    {
        self::start();
        return isset($_SESSION[$key]);
    }

    public static function remove($key)
    {
        self::start();
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }

    public static function removeAll()
    {
        self::start();
        session_unset();
        session_destroy();
    }

    public static function getAll()
    {
        self::start();
        return $_SESSION;
    }

    public static function flash($key)
    {
        self::start();
        if (isset($_SESSION[$key])) {
            $value = $_SESSION[$key];
            unset($_SESSION[$key]);
            return $value;
        }
        return null;
    }
}

Session::set('name', 'Mohammed');

echo Session::get('name');

Session::set('success', 'Data saved successfully!');

echo Session::flash('success');

var_dump(Session::check('name'));

Session::remove('name');

Session::removeAll();