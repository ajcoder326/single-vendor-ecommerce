<?php

namespace YourCompany\ProductVideo\Forms;

use Botble\Base\Forms\FormAbstract;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\Media\Enums\MediaFileType;
use YourCompany\ProductVideo\Models\ProductVideo;

class ProductVideoForm extends FormAbstract
{
    public function setup(): void
    {
        $this
            ->model(ProductVideo::class)
            ->setValidationRules([
                'title' => 'nullable|string|max:255',
                'description' => 'nullable|string',
                'video_type' => 'required|in:upload,url,youtube,vimeo',
                'media_file_id' => 'nullable|integer|exists:media_files,id',
                'video_url' => 'nullable|string',
                'thumbnail_id' => 'nullable|integer|exists:media_files,id',
                'is_featured' => 'boolean',
                'is_active' => 'boolean',
                'sort_order' => 'integer|min:0',
            ])
            ->add('title', 'text', [
                'label' => __('product-video::forms.title'),
                'label_attr' => ['class' => 'control-label required'],
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => __('product-video::forms.title_placeholder'),
                ],
                'help_text' => __('product-video::forms.title_help'),
            ])
            ->add('description', 'textarea', [
                'label' => __('product-video::forms.description'),
                'label_attr' => ['class' => 'control-label'],
                'attr' => [
                    'class' => 'form-control',
                    'rows' => 3,
                    'placeholder' => __('product-video::forms.description_placeholder'),
                ],
            ])
            ->add('video_type', 'select', [
                'label' => __('product-video::forms.video_type'),
                'label_attr' => ['class' => 'control-label required'],
                'attr' => [
                    'class' => 'form-control video-type-select',
                    'id' => 'video_type',
                ],
                'choices' => [
                    'upload' => __('product-video::forms.video_type_upload'),
                    'url' => __('product-video::forms.video_type_url'),
                    'youtube' => __('product-video::forms.video_type_youtube'),
                    'vimeo' => __('product-video::forms.video_type_vimeo'),
                ],
                'help_text' => __('product-video::forms.video_type_help'),
            ])
            ->add('media_file_id', 'media', [
                'label' => __('product-video::forms.video_file'),
                'label_attr' => ['class' => 'control-label'],
                'attr' => [
                    'class' => 'form-control',
                    'data-max-file-size' => (1024 * 1024 * 500), // 500MB
                ],
                'help_text' => __('product-video::forms.video_file_help'),
                'wrapper' => [
                    'class' => 'form-group video-upload-field',
                ],
            ])
            ->add('video_url', 'text', [
                'label' => __('product-video::forms.video_url'),
                'label_attr' => ['class' => 'control-label'],
                'attr' => [
                    'class' => 'form-control video-url-field',
                    'placeholder' => __('product-video::forms.video_url_placeholder'),
                ],
                'wrapper' => [
                    'class' => 'form-group video-url-field',
                ],
                'help_text' => __('product-video::forms.video_url_help'),
            ])
            ->add('thumbnail_id', 'media', [
                'label' => __('product-video::forms.thumbnail'),
                'label_attr' => ['class' => 'control-label'],
                'attr' => [
                    'class' => 'form-control',
                    'data-max-file-size' => (1024 * 1024 * 5), // 5MB
                ],
                'help_text' => __('product-video::forms.thumbnail_help'),
            ])
            ->add('is_featured', 'checkbox', [
                'label' => __('product-video::forms.is_featured'),
                'label_attr' => ['class' => 'control-label'],
                'attr' => [
                    'class' => 'form-check-input',
                ],
                'wrapper' => [
                    'class' => 'form-check',
                ],
            ])
            ->add('is_active', 'checkbox', [
                'label' => __('product-video::forms.is_active'),
                'label_attr' => ['class' => 'control-label'],
                'attr' => [
                    'class' => 'form-check-input',
                    'checked' => 'checked',
                ],
                'wrapper' => [
                    'class' => 'form-check',
                ],
                'value' => 1,
                'checked' => true,
            ])
            ->add('sort_order', 'number', [
                'label' => __('product-video::forms.sort_order'),
                'label_attr' => ['class' => 'control-label'],
                'attr' => [
                    'class' => 'form-control',
                    'value' => 0,
                ],
                'help_text' => __('product-video::forms.sort_order_help'),
            ]);
    }

    public function getFormOptions(): array
    {
        return parent::getFormOptions();
    }
}
