<?php

class PedidosHttpClient
{
    public static function get($url)
    {
        $maxIntentos = 3;

        for($i = 1; $i <= $maxIntentos; $i++)
        {
            $ch = curl_init();

            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);

            $response = curl_exec($ch);

            $httpCode = curl_getinfo(
                $ch,
                CURLINFO_HTTP_CODE
            );

            curl_close($ch);

            if(
                $response !== false
                && $httpCode >= 200
                && $httpCode < 300
            )
            {
                return json_decode(
                    $response,
                    true
                );
            }

            sleep(1);
        }

        return false;
    }

    public static function post($url, $data)
    {
        $maxIntentos = 3;

        for($i = 1; $i <= $maxIntentos; $i++)
        {
            $ch = curl_init($url);

            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);

            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json'
            ]);

            $response = curl_exec($ch);

            $httpCode = curl_getinfo(
                $ch,
                CURLINFO_HTTP_CODE
            );

            curl_close($ch);

            if(
                $response !== false
                && $httpCode >= 200
                && $httpCode < 300
            )
            {
                return json_decode(
                    $response,
                    true
                );
            }

            sleep(1);
        }

        return false;
    }

    public static function put($url, $data)
    {
        $maxIntentos = 3;

        for($i = 1; $i <= $maxIntentos; $i++)
        {
            $ch = curl_init($url);

            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);

            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json'
            ]);

            $response = curl_exec($ch);

            $httpCode = curl_getinfo(
                $ch,
                CURLINFO_HTTP_CODE
            );

            curl_close($ch);

            if(
                $response !== false
                && $httpCode >= 200
                && $httpCode < 300
            )
            {
                return json_decode(
                    $response,
                    true
                );
            }

            sleep(1);
        }

        return false;
    }
}