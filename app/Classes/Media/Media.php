<?php


namespace App\Classes\Media;


use Illuminate\Http\UploadedFile;

abstract class Media
{
    /**
     * @var UploadedFile
     */
    protected $file;

    /**
     * @var int
     */
    protected $file_name;

    /**
     * @var string
     */
    protected $file_extension;

    /**
     * Media constructor.
     * @param UploadedFile $file
     */
    public function __construct(UploadedFile $file)
    {
        $this->file = $file;
        $this->file_name = time();
        $this->file_extension = $this->file->extension();
    }

    /**
     * Set a specific file name
     *
     * @param string $file_name
     */
    public function setFileName(string $file_name): void
    {
        $this->file_name = $file_name;
    }

    /**
     * Save file and returns main path
     *
     * It return an array with the list of the url files saved.
     *
     * @return array
     */
    abstract public function save(): array;
}
