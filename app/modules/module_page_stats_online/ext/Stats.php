<?php

namespace app\modules\module_page_stats_online\ext;

class Stats
{
    public $Db;

    public function __construct($Db)
    {
        $this->Db = $Db;
    }
    
    public function DateProfile($date)
    {
        $stf = 0;
        $cur_time = time()+3600;
        $diff = $cur_time - $date;
    
        $seconds = array('секунду', 'секунды', 'секунд');
        $minutes = array('минуту', 'минуты', 'минут');
        $hours = array('час', 'часа', 'часов');
        $days = array('день', 'дня', 'дней');
        $months = array('месяц', 'месяца', 'месяцев');
        $years = array('год', 'года', 'лет');
    
        $phrase = array($seconds, $minutes, $hours, $days, $months, $years);
        $length = array(1, 60, 3600, 86400, 2630880, 31570560);
    
        for ($i = sizeof($length) - 1; ($i >= 0) && (($no = $diff / $length[$i]) <= 1); $i--) {;
        }
        if ($i < 0) {
            $i = 0;
        }
        $_time = $cur_time - ($diff % $length[$i]);
        $no = floor($no);
        $value = sprintf("%d %s ", $no, $this->getPhrase($no, $phrase[$i]));
    
        if (($stf == 1) && ($i >= 1) && (($cur_time - $_time) > 0)) {
            $value .= time_ago($_time);
        }
    
        return $value . ' назад';
    }

    public function getPhrase($number, $titles)
    {
        $cases = array(2, 0, 1, 1, 1, 2);

        return $titles[($number % 100 > 4 && $number % 100 < 20) ? 2 : $cases[min($number % 10, 5)]];
    }

    public function ServerName($ip)
    {
        switch(true):
            case($ip == "91.211.118.141:27015"):
                echo "<a id='server1'>KEY.SQ | AWP</a>";
                break;
            case($ip == "5.9.57.238:44444"):
                echo "<a id='server2'>KEY.SQ | MIRAGE</a>";
                break;            
        endswitch;
    }

}