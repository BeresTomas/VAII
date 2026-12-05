<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Class AnnouncementComment
 * One short reaction under an announcement. The ORM maps it to the DB table `announcement_comments`.
 * Every reaction belongs to one announcement (column `announcement_id`).
 *
 * @package App\Models
 */
class AnnouncementComment extends Model
{
    protected static ?string $tableName = 'announcement_comments';

    protected ?int $id = null;
    protected ?string $text;
    protected ?string $createdAt;
    protected ?string $author;
    protected ?int $announcement_id;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getText(): ?string
    {
        return $this->text;
    }

    public function setText(string $text): void
    {
        $this->text = $text;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    public function setCreatedAt(string $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    public function getAuthor(): ?string
    {
        return $this->author;
    }

    public function setAuthor(string $author): void
    {
        $this->author = $author;
    }

    public function getAnnouncementId(): ?int
    {
        return $this->announcement_id;
    }

    public function setAnnouncementId(int $announcementId): void
    {
        $this->announcement_id = $announcementId;
    }
}
