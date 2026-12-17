<?php
namespace App\Services;

class TgsxReportService
{
    public const SHEETS = ['c25'=>'Đại đội 25','b1'=>'Trung đội 1','b2'=>'Trung đội 2'];
    public function __construct(private GoogleSheetsService $sheets) {}
    public function blank(): array { return ['count'=>0,'chi'=>0,'nhap'=>0,'khac'=>0,'thu'=>0,'lai'=>0]; }
    private function add(array &$total, array $r): void { foreach ($this->blank() as $k=>$v) $total[$k]+=$r[$k]; }
    public function build(string $sheet, int $year, int $legacyYear=0): array
    {
        abort_unless(isset(self::SHEETS[$sheet]),422);
        $months=$quarters=$years=$products=$units=[]; $warnings=[]; $unknown=0; $dashboard=$this->blank();
        foreach(range(1,12) as $m) $months[$m]=$this->blank();
        foreach(range(1,4) as $q) $quarters[$q]=$this->blank();
        // Read formatted dates and raw numeric values in a single API response.
        foreach($this->sheets->readReportRows("'{$sheet}'!A4:M") as $i=>$row){
            if(trim((string)($row[0]??''))==='' && trim((string)($row[1]??''))==='') continue;
            $date=$this->date($row[0]??null,$legacyYear);
            if(!$date){$unknown++;continue;}
            [$y,$m]=$date;
            $n=[]; $bad=false;
            foreach([4,5,6,7,8,9] as $c){$v=$row[$c]??''; if($v===''||$v===null){$n[$c]=0;continue;} if(!is_int($v)&&!is_float($v)){ $bad=true; break; } $n[$c]=$v;}
            if($bad){$warnings[]=$i+4;continue;}
            $r=['count'=>1,'chi'=>$n[5],'nhap'=>$n[7],'khac'=>$n[9],'thu'=>$n[7]+$n[9],'lai'=>$n[7]+$n[9]-$n[5]];
            $years[$y]??=$this->blank(); $this->add($years[$y],$r);
            if($y!==$year)continue;
            $this->add($dashboard,$r);$this->add($months[$m],$r);$this->add($quarters[(int)ceil($m/3)],$r);
            $name=trim((string)($row[1]??''));$unit=trim((string)($row[2]??''));
            if($name===''||$unit==='')continue;
            $key=mb_strtolower($name).'|'.mb_strtolower($unit);
            $products[$key]??=['name'=>$name,'unit'=>$unit,'months'=>array_fill(1,12,0),'chi'=>0,'nhap'=>0,'khac'=>0];
            $products[$key]['months'][$m]+=$n[6]+$n[8];
            foreach(['chi'=>4,'nhap'=>6,'khac'=>8] as $k=>$c)$products[$key][$k]+=$n[$c];
        }
        ksort($years);ksort($products);
        return compact('dashboard','months','quarters','years','products','warnings','unknown');
    }
    private function date(mixed $v,int $legacy): ?array
    {
        // Google Sheets serial dates (UNFORMATTED_VALUE + SERIAL_NUMBER).
        if(is_int($v)||is_float($v)){
            if($v<1||$v>2958465)return null;
            $d=(new \DateTimeImmutable('1899-12-30'))->modify('+'.(int)$v.' days');
            return [(int)$d->format('Y'),(int)$d->format('n')];
        }
        $s=trim((string)$v);
        if(preg_match('/^(\d{4})-(\d{1,2})-(\d{1,2})$/D',$s,$a)){[$y,$m,$d]=[(int)$a[1],(int)$a[2],(int)$a[3]];}
        elseif(preg_match('~^(\d{1,2})[/-](\d{1,2})(?:[/-](\d{4}))?$~D',$s,$a)){[$d,$m,$y]=[(int)$a[1],(int)$a[2],(int)($a[3]??$legacy)];}
        else return null;
        return $y>0&&checkdate($m,$d,$y)?[$y,$m]:null;
    }
}
