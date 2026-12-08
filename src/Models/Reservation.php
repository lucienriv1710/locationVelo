<?php
declare(strict_types=1);

namespace App\Models;

class Reservation
{
    private ?int $resId = null;
    private string $resNum = '';
    private ?int $bikeId = null;
    private string $citizenName = '';
    private string $citizenEmail = '';
    private ?string $resDate = null;
    private ?string $startDate = null;
    private ?string $endDate = null;
    private string $status = 'pending'; 
    private ?int $processedBy = null;
    private string $registrationNumber = '';
    private ?string $processedByName = null;



    public function getResId(): ?int
    {
        return $this->resId;
    }

    public function getResNum(): string
    {
        return $this->resNum;
    }

    public function getBikeId(): ?int
    {
        return $this->bikeId;
    }

    public function getCitizenName(): string
    {
        return $this->citizenName;
    }

    public function getCitizenEmail(): string
    {
        return $this->citizenEmail;
    }

    public function getResDate(): ?string
    {
        return $this->resDate;
    }

    public function getStartDate(): ?string
    {
        return $this->startDate;
    }

    public function getEndDate(): ?string
    {
        return $this->endDate;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getProcessedBy(): ?int
    {
        return $this->processedBy;
    }

    public function getRegistrationNumber(): string
    {
        return $this->registrationNumber;
    }

    public function getProcessedByName(): ?string
    {
        return $this->processedByName;
    }

    public function setResId(int|string $resId): void
    {
        $this->resId = (int) $resId;
    }

    public function setResNum(string $resNum): void
    {
        $this->resNum = $resNum;
    }

    public function setBikeId(int|string $bikeId): void
    {
        $this->bikeId = (int) $bikeId;
    }

    public function setCitizenName(string $citizenName): void
    {
        $this->citizenName = $citizenName;
    }

    public function setCitizenEmail(string $citizenEmail): void
    {
        $this->citizenEmail = $citizenEmail;
    }

    public function setResDate(?string $resDate): void
    {
        $this->resDate = $resDate;
    }

    public function setStartDate(?string $startDate): void
    {
        $this->startDate = $startDate;
    }

    public function setEndDate(?string $endDate): void
    {
        $this->endDate = $endDate;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function setProcessedBy(int|string|null $processedBy): void
    {
        if ($processedBy === null) {
            $this->processedBy = null;
        } else {
            $this->processedBy = (int) $processedBy;
        }
    }

    public function setRegistrationNumber(string $registrationNumber): void
    {
        $this->registrationNumber = $registrationNumber;
    }

    public function setProcessedByName(?string $processedByName): void
    {
        $this->processedByName = $processedByName;
    }
}
