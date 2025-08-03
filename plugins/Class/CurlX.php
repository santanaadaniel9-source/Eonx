<?php

class CurlX {
    
    public static function Get($url, $headers = null, $cookie = null, $proxies = null) {
        $ch = curl_init();
        
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36');
        
        if ($headers) {
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        }
        
        if ($cookie) {
            curl_setopt($ch, CURLOPT_COOKIEJAR, sys_get_temp_dir() . "/cookie_$cookie.txt");
            curl_setopt($ch, CURLOPT_COOKIEFILE, sys_get_temp_dir() . "/cookie_$cookie.txt");
        }
        
        if ($proxies && isset($proxies['SERVER']) && isset($proxies['AUTH'])) {
            curl_setopt($ch, CURLOPT_PROXY, $proxies['SERVER']);
            curl_setopt($ch, CURLOPT_PROXYUSERPWD, $proxies['AUTH']);
            curl_setopt($ch, CURLOPT_PROXYTYPE, CURLPROXY_SOCKS5);
        }
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        return (object) [
            'body' => $response,
            'http_code' => $httpCode
        ];
    }
    
    public static function Post($url, $data, $headers = null, $cookie = null, $proxies = null) {
        $ch = curl_init();
        
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36');
        
        if ($headers) {
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        }
        
        if ($cookie) {
            curl_setopt($ch, CURLOPT_COOKIEJAR, sys_get_temp_dir() . "/cookie_$cookie.txt");
            curl_setopt($ch, CURLOPT_COOKIEFILE, sys_get_temp_dir() . "/cookie_$cookie.txt");
        }
        
        if ($proxies && isset($proxies['SERVER']) && isset($proxies['AUTH'])) {
            curl_setopt($ch, CURLOPT_PROXY, $proxies['SERVER']);
            curl_setopt($ch, CURLOPT_PROXYUSERPWD, $proxies['AUTH']);
            curl_setopt($ch, CURLOPT_PROXYTYPE, CURLPROXY_SOCKS5);
        }
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        return (object) [
            'body' => $response,
            'http_code' => $httpCode
        ];
    }
    
    public static function ParseString($text, $start, $end) {
        $startPos = strpos($text, $start);
        if ($startPos === false) {
            return '';
        }
        
        $startPos += strlen($start);
        $endPos = strpos($text, $end, $startPos);
        
        if ($endPos === false) {
            return '';
        }
        
        return substr($text, $startPos, $endPos - $startPos);
    }
}
