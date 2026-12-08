<?php
declare(strict_types=1);

namespace App\Models;

/** Entité Bike : un vélo, rempli par hydrate(). */
class Bike
{
    private ?int $bikeId = null;
    private string $registrationNumber = '';
    private bool $available = false;
    private ?string $photo = null;

    // ----- Getters -----

    public function getBikeId(): ?int
    {
        return $this->bikeId;
    }

    public function getRegistrationNumber(): string
    {
        return $this->registrationNumber;
    }

    public function isAvailable(): bool
    {
        return $this->available;
    }

    public function getPhoto(): ?string
    {
        return $this->photo;
    }
    public function setBikeId(int|string $bikeId): void
    {
        $this->bikeId = (int) $bikeId;
    }

    public function setRegistrationNumber(string $registrationNumber): void
    {
        $this->registrationNumber = $registrationNumber;
    }

    public function setAvailability(int|string|bool|null $availability): void
    {
        $this->available = (bool) $availability;
    }

    public function setPhoto(?string $photo): void
    {
        $this->photo = $photo;
    }
}
