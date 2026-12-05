<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Class Announcement
 * One announcement from the admins (Oznam). The ORM maps it to the DB table `announcements`.
 * Type is 'termin', 'skolenie' or 'zvaz' (shown as a label), a pinned announcement (pinned = 1) is shown first.
 *
 * @package App\Models
 */
class Announcement extends Model
{
    protected ?int $id = null;
    protected ?string $title;
    protected ?string $text;
    protected ?string $createdAt;
    protected ?string $author;
    protected ?string $type;
    protected ?int $pinned = 0;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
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

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): void
    {
        $this->type = $type;
    }

    public function getPinned(): ?int
    {
        return $this->pinned;
    }

    public function setPinned(int $pinned): void
    {
        $this->pinned = $pinned;
    }

    /**
     * Returns the number of reactions under this announcement.
     *
     * @return int
     * @throws \Exception
     */
    public function getCommentCount(): int
    {
        return AnnouncementComment::getCount('`announcement_id` = ?', [$this->id]);
    }

    /**
     * Returns the name of the type in Slovak (shown on the labels).
     *
     * @return string
     */
    public function getTypeName(): string
    {
        if ($this->type == 'termin') {
            return 'Termín';
        } elseif ($this->type == 'skolenie') {
            return 'Školenie';
        }
        return 'Zväz';
    }

    /**
     * Returns the short Slovak name of the month when the announcement was published (for the date tile).
     *
     * @return string
     */
    public function getMonthName(): string
    {
        $months = ['JAN', 'FEB', 'MAR', 'APR', 'MÁJ', 'JÚN', 'JÚL', 'AUG', 'SEP', 'OKT', 'NOV', 'DEC'];
        // date('n') vrati cislo mesiaca 1-12, pole sa cisluje od 0
        return $months[date('n', strtotime($this->createdAt)) - 1];
    }

    /**
     * Returns the beginning of the text without BBCode tags (at most 160 characters) for the list of announcements.
     *
     * @return string
     */
    public function getExcerpt(): string
    {
        $tags = ['[b]', '[/b]', '[i]', '[/i]', '[u]', '[/u]', '[quote]', '[/quote]', '[code]', '[/code]',
            '[list]', '[/list]', '[*]', '[url]', '[/url]'];
        $text = str_replace($tags, '', $this->text);
        if (mb_strlen($text) > 160) {
            return mb_substr($text, 0, 160) . '…';
        }
        return $text;
    }
}
