<?php

namespace App\Service;

use App\Service\DriveFiles\DriveFile;
use App\Service\Spreadsheets\Sheet;

class FileService implements FileServiceInterface
{
    /**
     * Vérifie si un fichier, identifié par son nom et son type, se trouve dans
     * le tableau de fichiers fourni.
     *
     * @param DriveFile[] $fileArray Le tableau de fichiers dans lequel chercher.
     * @param string $fileName Le nom du fichier recherché.
     * @param string $fileType Le type MIME du fichier recherché.
     *
     * @return bool `true` si le fichier apparaît au moins une fois dans le
     *              tableau, `false` sinon.
     */
    public function fileExists(array $fileArray, string $fileName, string $fileType): bool
    {
        $fileExists = false;
        foreach ($fileArray as $file) {
            $fileExists = ($fileExists || $file->name === $fileName && $file->mimeType === $fileType);
        }

        return $fileExists;
    }

    /**
     * Retourne les données d'exemple pour le type de données demandé.
     *
     * Les types possibles sont :
     * - `configuration` ;
     * - `exercises` ;
     * - `modules` ;
     * - `profiles` ;
     * - `programmes` ;
     * - et `translations`.
     *
     * @param string $dataType Le type de données d'exemple.
     *
     * @return Sheet[] Le tableau de feuilles correspondant aux données d'exemple
     *                 pour le type demandé.
     */
    public function getSampleData(string $dataType): array
    {
        $sheets = [];
        $stdObjects = json_decode(file_get_contents(__DIR__ . '/../../data/samples/' . $dataType . '.json'));

        foreach ($stdObjects as $object) {
            $sheets[] = new Sheet($object->id, $object->range, $object->data);
        }

        return $sheets;
    }

    /**
     * Retourne les données d'exemple pour le type de données demandé, en y
     * affectant l'ID de parent donné.
     *
     * Les types possibles sont :
     *  - `configuration` ;
     *  - `exercises` ;
     *  - `modules` ;
     *  - `profiles` ;
     *  - `programmes` ;
     *  - et `translations`.
     *
     * @param string $dataType Le type de données d'exemple.
     * @param string $id L'ID du fichier parent à rajouter aux feuilles après
     *                   désérialisation.
     *
     * @return Sheet[] Le tableau de feuilles correspondant aux données d'exemple
     *                  pour le type demandé.
     */
    public function getSampleDataWithId(string $dataType, string $id): array
    {
        $sheets = $this->getSampleData($dataType);
        foreach ($sheets as $sheet) {
            $sheet->id = $id;
        }

        return $sheets;
    }
}