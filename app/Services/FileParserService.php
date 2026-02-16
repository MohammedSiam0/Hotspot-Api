<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Smalot\PdfParser\Parser;

class FileParserService
{
    /**
     * Validate the uploaded file
     *
     * @param UploadedFile $file
     * @return void
     * @throws \Exception
     */
    public function validate($file)
    {
        $allowedExtensions = ['pdf', 'csv', 'txt'];
        $extension = strtolower($file->getClientOriginalExtension());

        if (!in_array($extension, $allowedExtensions)) {
            throw new \Exception('صيغة الملف غير مدعومة. الصيغ المدعومة: PDF, CSV, TXT');
        }

        if ($file->getSize() > 10485760) { // 10MB
            throw new \Exception('حجم الملف يتجاوز الحد الأقصى المسموح به (10MB)');
        }
    }

    /**
     * Parse the file and extract credentials
     *
     * @param string $filePath
     * @param string $extension
     * @return array
     * @throws \Exception
     */
    public function parse($filePath, $extension)
    {
        $extension = strtolower($extension);

        switch ($extension) {
            case 'pdf':
                return $this->parsePdf($filePath);
            case 'csv':
                return $this->parseCsv($filePath);
            case 'txt':
                return $this->parseTxt($filePath);
            default:
                throw new \Exception('صيغة الملف غير مدعومة');
        }
    }

    /**
     * Parse PDF file
     *
     * @param string $filePath
     * @return array
     * @throws \Exception
     */
    private function parsePdf($filePath)
    {
        try {
            $parser = new Parser();
            $pdf = $parser->parseFile($filePath);
            $text = $pdf->getText();

            return $this->extractCredentialsFromText($text);
        } catch (\Exception $e) {
            throw new \Exception('فشل في قراءة ملف PDF: ' . $e->getMessage());
        }
    }

    /**
     * Parse CSV file
     *
     * @param string $filePath
     * @return array
     * @throws \Exception
     */
    private function parseCsv($filePath)
    {
        $credentials = [];
        $handle = fopen($filePath, 'r');

        if (!$handle) {
            throw new \Exception('فشل في فتح ملف CSV');
        }

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) >= 2) {
                $credentials[] = [
                    'username' => trim($row[0]),
                    'password' => trim($row[1])
                ];
            }
        }

        fclose($handle);

        return $credentials;
    }

    /**
     * Parse TXT file
     *
     * @param string $filePath
     * @return array
     */
    private function parseTxt($filePath)
    {
        $content = file_get_contents($filePath);
        $lines = array_filter(explode("\n", $content), fn($line) => !empty(trim($line)));

        return $this->extractCredentialsFromLines($lines);
    }

    /**
     * Extract credentials from text using regex
     *
     * @param string $text
     * @return array
     */
    private function extractCredentialsFromText($text)
    {
        $credentials = [];
        $lines = explode("\n", $text);

        return $this->extractCredentialsFromLines($lines);
    }

    /**
     * Extract credentials from array of lines
     *
     * @param array $lines
     * @return array
     */
    private function extractCredentialsFromLines($lines)
    {
        $credentials = [];
        $currentCredential = ['username' => null, 'password' => null];

        foreach ($lines as $line) {
            $line = trim($line);

            if (preg_match('/Username[\s:]*(\S+)/i', $line, $matches)) {
                $currentCredential['username'] = $matches[1];
            }

            if (preg_match('/Password[\s:]*(\S+)/i', $line, $matches)) {
                $currentCredential['password'] = $matches[1];
            }

            // If we have both username and password, add to credentials
            if ($currentCredential['username'] && $currentCredential['password']) {
                $credentials[] = $currentCredential;
                $currentCredential = ['username' => null, 'password' => null];
            }
        }

        return $credentials;
    }
}
