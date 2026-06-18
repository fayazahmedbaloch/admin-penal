<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDesignRequest;
use App\Http\Requests\UpdateDesignRequest;
use App\Models\Design;
use App\Models\ProductSize;
use App\Models\ProductType;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\File;
use Illuminate\Http\UploadedFile;

class DesignController extends Controller
{
    public function index(): View
    {
        $designs = Design::with('productType')->latest()->paginate(15);
        return view('admin.designs.index', compact('designs'));
    }

    public function create(): View
    {
        $productTypes = ProductType::where('is_active', true)->get();
        $productSizes = ProductSize::where('is_active', true)->orderBy('sort_order')->get();
        return view('admin.designs.create', compact('productTypes', 'productSizes'));
    }

    public function store(StoreDesignRequest $request): RedirectResponse
    {
        $this->authorize('create', Design::class);

        $data = $request->validated();
        $data['product_size_ids'] = $request->input('product_size_ids', []);
        if (empty($data['product_size_ids'])) {
            $data['product_size_ids'] = null;
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            /** @var UploadedFile $file */
            $file = $request->file('image');
            $path = $this->compressAndStoreImage($file);
            $data['image'] = $path;
        }

        Design::create($data);

        return redirect()->route('admin.designs.index')
            ->with('success', 'Design created successfully');
    }

    public function edit(Design $design): View
    {
        $productTypes = ProductType::where('is_active', true)->get();
        $productSizes = ProductSize::where('is_active', true)->orderBy('sort_order')->get();
        return view('admin.designs.edit', compact('design', 'productTypes', 'productSizes'));
    }

    public function update(UpdateDesignRequest $request, Design $design): RedirectResponse
    {
        $this->authorize('update', $design);

        $data = $request->validated();
        $data['product_size_ids'] = $request->input('product_size_ids', []);
        if (empty($data['product_size_ids'])) {
            $data['product_size_ids'] = null;
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image from public folder
            if ($design->image && File::exists(public_path($design->image))) {
                File::delete(public_path($design->image));
            }
            /** @var UploadedFile $file */
            $file = $request->file('image');
            $path = $this->compressAndStoreImage($file);
            $data['image'] = $path;
        }

        $design->update($data);

        return redirect()->route('admin.designs.index')
            ->with('success', 'Design updated successfully');
    }

    /**
     * Compress and store an uploaded image. Returns the storage path.
     */
    private function compressAndStoreImage(UploadedFile $file): string
    {
        try {
            $contents = file_get_contents($file->getRealPath());
            $resource = @imagecreatefromstring($contents);
            if (!$resource) {
                $directory = public_path('designs');
                if (!File::exists($directory)) {
                    File::makeDirectory($directory, 0755, true);
                }
                $filename = 'designs/' . uniqid('', true) . '.' . $file->extension();
                $file->move($directory, basename($filename));
                return $filename;
            }

            $width = imagesx($resource);
            $height = imagesy($resource);

            // Resize if very large
            $maxWidth = 2000;
            if ($width > $maxWidth) {
                $ratio = $maxWidth / $width;
                $newW = (int) round($width * $ratio);
                $newH = (int) round($height * $ratio);
                $new = imagecreatetruecolor($newW, $newH);

                // Preserve transparency for PNG/GIF
                $mime = $file->getClientMimeType();
                if (in_array($mime, ['image/png', 'image/gif'])) {
                    imagealphablending($new, false);
                    imagesavealpha($new, true);
                    $transparent = imagecolorallocatealpha($new, 255, 255, 255, 127);
                    imagefilledrectangle($new, 0, 0, $newW, $newH, $transparent);
                }

                imagecopyresampled($new, $resource, 0, 0, 0, 0, $newW, $newH, $width, $height);
                imagedestroy($resource);
                $resource = $new;
            }

            $mime = $file->getClientMimeType();
            $isPng = in_array($mime, ['image/png', 'image/gif']);

            ob_start();
            if ($isPng) {
                // PNG compression level 6 (0-9)
                imagepng($resource, null, 6);
                $ext = 'png';
            } else {
                // JPEG quality 85
                imagejpeg($resource, null, 85);
                $ext = 'jpg';
            }
            $imageData = ob_get_clean();
            imagedestroy($resource);

            $directory = public_path('designs');
            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }

            $filename = 'designs/' . uniqid('', true) . '.' . $ext;
            file_put_contents(public_path($filename), $imageData);

            return $filename;
        } catch (\Throwable $e) {
            // fallback to public folder if compression fails
            $directory = public_path('designs');
            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }
            $filename = 'designs/' . uniqid('', true) . '.' . $file->extension();
            $file->move($directory, basename($filename));
            return $filename;
        }
    }

    public function destroy(Design $design): RedirectResponse
    {
        $this->authorize('delete', $design);

        // Delete image from public folder
        if ($design->image && File::exists(public_path($design->image))) {
            File::delete(public_path($design->image));
        }

        $design->delete();

        return redirect()->route('admin.designs.index')
            ->with('success', 'Design deleted successfully');
    }

    public function toggleFeatured(Design $design): RedirectResponse
    {
        $this->authorize('update', $design);

        $design->update(['is_featured' => !$design->is_featured]);

        $message = $design->is_featured ? 'marked as featured' : 'removed from featured';

        return back()->with('success', "Design {$message}");
    }

    public function toggleActive(Design $design): RedirectResponse
    {
        $this->authorize('update', $design);

        $design->update(['is_active' => !$design->is_active]);

        $message = $design->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "Design {$message}");
    }
}
