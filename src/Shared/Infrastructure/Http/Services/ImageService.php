<?php

namespace Src\Shared\Infrastructure\Http\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Src\Shared\Infrastructure\Eloquent\Models\Image;

class ImageService
{
    protected Model $model;
    public string $oldImage;
    public string $path;
    public string $disk;
    public string $name;
    public string $urlimage;
    public string $extension;
    public UploadedFile $image;

    /**
     * Actualizar imagen de una entidad
     *
     * @param Model $model
     * @param UploadedFile $image
     * @param string $path
     * @param string $disk
     * @return Image
     */
    public function execute(Model $model, UploadedFile $image, string $path = '/images', string $disk = 'public_upload')
    {
        return  $this->setImage($image)
            ->setModel($model)
            ->setDisk($disk)
            ->setPath($path)
            ->setOldImage($model->imagen->path ?? '')
            ->setName($image->hashName())
            ->setUrlimage($this->getPath() . '/' . $this->getName())
            ->setExtension($image->extension())
            ->dropFile()
            ->save();
    }
    public function dropFile()
    {
        if (isset($this->model->image)) {
            $this->model->image()->delete();
        }
        return $this;
    }
    public function save(): Image
    {
        $this->image->storeAs($this->path,  $this->getName(), $this->disk);
        $image = new Image(['name' => $this->getName(), 'extension' => $this->extension, 'file' => $this->getFullUrlimage()]);
        $this->model->image()->save($image);
        if ($this->oldImage && Storage::disk($this->disk)->exists($this->oldImage)) {
            Storage::disk($this->disk)->delete($this->oldImage);
        }
        return $image;
    }

    /**
     * Set the value of oldImage
     *
     * @return  self
     */
    public function setOldImage($oldImage)
    {
        $this->oldImage = $oldImage;
        return $this;
    }

    /**
     * Set the value of path
     *
     * @return  self
     */
    public function setPath($path)
    {
        $this->path = $path;
        return $this;
    }

    /**
     * Set the value of disk
     *
     * @return  self
     */
    public function setDisk($disk)
    {
        $this->disk = $disk;
        return $this;
    }


    /**
     * Set the value of image
     *
     * @return  self
     */
    public function setImage($image)
    {
        $this->image = $image;
        return $this;
    }

    /**
     * Set the value of name
     *
     * @return  self
     */
    public function setName($name)
    {
        $this->name = $name;
        return $this;
    }

    /**
     * Set the value of extension
     *
     * @return  self
     */
    public function setExtension($extension)
    {
        $this->extension = $extension;
        return $this;
    }

    /**
     * Get the value of urlimage
     */
    public function getUrlimage()
    {
        return $this->urlimage;
    }
    /**
     * Get the value of urlimage
     */
    public function getFullUrlimage()
    {
        // if ($this->getDisk() == 's3') {
        //     return config('app.url_img') . $this->urlimage;
        // }
        return $this->urlimage;
    }

    /**
     * Set the value of urlimage
     *
     * @return  self
     */
    public function setUrlimage($urlimage)
    {
        $this->urlimage = $urlimage;
        return $this;
    }

    /**
     * Get the value of name
     */
    public function getName()
    {
        return slugify($this->name);
    }

    /**
     * Get the value of path
     */
    public function getPath()
    {
        return $this->path;
    }

    /**
     * Set the value of model
     *
     * @return  self
     */
    public function setModel($model)
    {
        $this->model = $model;
        return $this;
    }

    /**
     * Get the value of disk
     */
    public function getDisk()
    {
        return $this->disk;
    }
}
