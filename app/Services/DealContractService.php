<?php

namespace App\Services;

use App\Models\Deal;
use App\Models\DealContract;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;

class DealContractService
{
    /**
     * @param  array<int, UploadedFile>  $files
     * @return Collection<int, DealContract>
     */
    public function storeMany(Deal $deal, User $user, array $files): Collection
    {
        return collect($files)->map(fn (UploadedFile $file) => $this->store($deal, $user, $file));
    }

    public function store(Deal $deal, User $user, UploadedFile $file): DealContract
    {
        $path = $file->store('contracts/'.$deal->id, 'public');

        return DealContract::create([
            'deal_id' => $deal->id,
            'user_id' => $user->id,
            'original_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
        ]);
    }

    public function delete(DealContract $contract): void
    {
        $contract->deleteFile();
        $contract->delete();
    }
}
