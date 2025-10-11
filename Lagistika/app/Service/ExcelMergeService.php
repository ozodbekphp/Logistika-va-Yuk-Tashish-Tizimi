<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

class ExcelMergeService
{
    public static function mergeReports(array $files, string $output)
    {
        $finalSpreadsheet = new Spreadsheet();
        $finalSheet = $finalSpreadsheet->getActiveSheet();
        $row = 1;

        $isFirst = true;
        foreach ($files as $file) {
            $spreadsheet = IOFactory::load($file);
            $sheetData = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

            if (!$isFirst) {
                array_shift($sheetData); // headerni olib tashla
            }
            $isFirst = false;

            foreach ($sheetData as $line) {
                $col = 1;
                foreach ($line as $value) {
                    $finalSheet->setCellValueByColumnAndRow($col, $row, $value);
                    $col++;
                }
                $row++;
            }
            $row++;
        }

        $writer = IOFactory::createWriter($finalSpreadsheet, 'Xlsx');
        $writer->save($output);
    }
}
