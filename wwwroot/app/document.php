<?php

class Document {

    /**
     * Check if the file representing this content exists
     * @return Boolean
     */
    public function exists()
    {
        return $this->file->exists();
    }

    /**
     * Get raw content
     * @return String
     */
    public function rawContent()
    {
        if ($this->exists()) {
            return file_get_contents($this->file->path());
        } else {
            return file_get_contents($this->errorFile->path());
        }
    }

}
