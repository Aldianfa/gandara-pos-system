<?php

namespace App\Services;

use App\Contracts\Repositories\ShiftRepositoryInterface;
use App\Models\Shift;
use Carbon\Carbon;
use Exception;

class ShiftService
{
    protected ShiftRepositoryInterface $shiftRepository;

    public function __construct(ShiftRepositoryInterface $shiftRepository)
    {
        $this->shiftRepository = $shiftRepository;
    }

    public function getActiveShift(int $userId): ?Shift
    {
        return $this->shiftRepository->findActiveShiftForUser($userId);
    }

    public function openShift(int $userId, int $outletId, float $openingBalance): Shift
    {
        // Cek apakah ada shift yang masih aktif
        $activeShift = $this->getActiveShift($userId);
        if ($activeShift) {
            throw new Exception("Anda masih memiliki shift aktif yang belum ditutup.");
        }

        return $this->shiftRepository->create([
            'user_id' => $userId,
            'outlet_id' => $outletId,
            'opening_balance' => $openingBalance,
            'status' => 'OPEN',
            'started_at' => Carbon::now(),
        ]);
    }

    public function closeShift(int $shiftId, float $closingBalance): bool
    {
        $shift = $this->shiftRepository->find($shiftId);
        if (!$shift || $shift->status !== 'OPEN') {
            throw new Exception("Shift tidak ditemukan atau sudah ditutup.");
        }

        return $this->shiftRepository->update($shiftId, [
            'closing_balance' => $closingBalance,
            'status' => 'CLOSED',
            'ended_at' => Carbon::now(),
        ]);
    }
}
