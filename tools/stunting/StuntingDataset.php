<?php
/**
 * StuntingDataset.php (F2)
 * Kontrak bersama untuk seluruh dataset importer stunting (F1-F7).
 * build()  : validasi + susun baris siap-upsert dari blob sumber (fail-fast).
 * upsert() : tulis ke DB (transaction aman), atau hitung rencana saat dry-run.
 */

abstract class StuntingDataset
{
    /** @var string nama dataset utk opsi --only */
    public $name = '';

    /** @var string nama tabel utk laporan */
    protected $reportTable = '';

    /** @var string[] */
    protected $warnings = array();

    /** @var int jumlah warning yang sudah dibaca via getNewWarnings() */
    private $printedWarnings = 0;

    abstract public function build($data, $geoKap, $geoKal);

    /**
     * @return array<string, array{insert:int,update:int,skip:int}>
     */
    abstract public function upsert(PDO $pdo, $rows, $dryRun = false);

    public function getWarnings()
    {
        return $this->warnings;
    }

    /**
     * Hanya warning yang belum pernah dibaca pemanggil (dipakai CLI agar
     * warning dari build() dan upsert() tampil sekali).
     */
    public function getNewWarnings()
    {
        $new = array_slice($this->warnings, $this->printedWarnings);
        $this->printedWarnings = count($this->warnings);
        return $new;
    }

    /**
     * rowCount ON DUPLICATE KEY UPDATE: 1=insert baru, 2=ada perubahan, 0=tanpa perubahan.
     */
    protected function affectedToBucket($rowCount)
    {
        if ($rowCount >= 2) {
            return 'update';
        }
        return $rowCount === 1 ? 'insert' : 'skip';
    }

    protected function emptyCounts()
    {
        return array('insert' => 0, 'update' => 0, 'skip' => 0);
    }

    /**
     * Validasi nilai persentase/decimal dalam rentang; null diteruskan.
     */
    protected function numericInRange($value, $label, $min = 0, $max = 100, $allowNull = true)
    {
        if ($value === null) {
            if ($allowNull) {
                return null;
            }
            throw new RuntimeException("$label wajib diisi");
        }
        if (!is_numeric($value)) {
            throw new RuntimeException("$label bukan angka: " . var_export($value, true));
        }
        $value = (float)$value;
        if ($value < $min || $value > $max) {
            throw new RuntimeException("$label di luar rentang $min-$max: $value");
        }
        return $value;
    }

    /**
     * Validasi nilai integer >= min; null diteruskan.
     */
    protected function intOrNull($value, $label, $min = 0)
    {
        if ($value === null) {
            return null;
        }
        if (!is_numeric($value) || (int)$value != $value) {
            throw new RuntimeException("$label bukan integer: " . var_export($value, true));
        }
        $value = (int)$value;
        if ($value < $min) {
            throw new RuntimeException("$label < $min: $value");
        }
        return $value;
    }

    protected function validYear($year, $label)
    {
        if (!$this->isIntegerish($year) || (int)$year < 2000 || (int)$year > 2199) {
            throw new RuntimeException("$label tahun tidak valid: " . var_export($year, true));
        }
        return (int)$year;
    }

    protected function isIntegerish($value)
    {
        return is_int($value) || (is_numeric($value) && (string)(int)$value === (string)$value);
    }

    /**
     * Alias key toleran salah eja ganda (A9): kompresi huruf berulang.
     * Contoh: KEPUHHARJO -> KEPUHARJO, SUMBERREJO -> SUMBEREJO.
     */
    protected function compressedKey($key)
    {
        return preg_replace('/(.)\1+/', '$1', strtoupper((string)$key));
    }
}
