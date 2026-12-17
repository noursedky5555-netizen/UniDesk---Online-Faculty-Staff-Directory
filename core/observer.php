<?php
declare(strict_types=1);

interface DirectoryObserver { public function update(array $staff): void; }

final class StaffDirectoryModel
{
    /** @var DirectoryObserver[] */
    private array $observers = [];
    private array $staff = [];
    public function attach(DirectoryObserver $observer): void { $this->observers[] = $observer; }
    public function setStaff(array $staff): void { $this->staff = $staff; $this->notify(); }
    public function getStaff(): array { return $this->staff; }
    private function notify(): void { foreach ($this->observers as $observer) $observer->update($this->staff); }
}

final class StaffListViewObserver implements DirectoryObserver
{
    public array $latest = [];
    public function update(array $staff): void { $this->latest = $staff; }
}

final class SearchViewObserver implements DirectoryObserver
{
    public array $latest = [];
    public function update(array $staff): void { $this->latest = $staff; }
}
