<?php

class IPFlag

{

        public static function getCountryCode(string $ip)

        {

                $ip2long = ip2long($ip);

                $output = executeQuery('allbandazole.getCountryByIP', ['ip' => $ip2long]);

//                if (isset($output->data) && isset($output->data->country) && $output->data->start_ip <= $ip2long && $output->data->country!= 'KR')  //한국은 태극기 달지 않기

                if (isset($output->data) && isset($output->data->country) && $output->data->start_ip <= $ip2long) //태극기포함 무조건달기

{

                        $ipflag = sprintf('<img src="https://flagcdn.com/16x12/%s.png" alt="%s" title="%s">', strtolower($output->data->country), $output->data->country, $output->data->country);

                        return $ipflag;

                }

        }

}