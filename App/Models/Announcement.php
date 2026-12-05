<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Class Announcement
 * One announcement from the admins (Oznam). The ORM maps it to the DB table `announcements`.
 * Type is 'termin', 'skolenie' or 'zvaz', deadline is optional (NULL = no deadline),
 * a pinned announcement (pinned = 1) is shown first.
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
    protected ?string $deadline = null;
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

    public function getDeadline(): ?string
    {
        return $this->deadline;
    }

    public function setDeadline(?string $deadline): void
    {
        $this->deadline = $deadline;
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
     * Returns how many days are left until the deadline: 0 = today, a negative number = the deadline has passed,
     * null = the announcement has no deadline.
     *
     * @return int|null
     */
    public function getDaysLeft(): ?int
    {
        if ($this->deadline == null) {
            return null;
        }
        // Rozdiel v sekundach medzi terminom a dnesnym dnom, vydeleny poctom sekund za jeden den (86400)
        return (int)floor((strtotime($this->deadline) - strtotime(date('Y-m-d'))) / 86400);
    }

    /**
     * Returns the days left as a Slovak text, e.g. "ostáva 1 deň", "ostávajú 3 dni", "ostáva 26 dní".
     *
     * @return string
     */
    public function getDaysLeftText(): string
    {
        $days = $this->getDaysLeft();
        if ($days == 0) {
            return 'dnes je posledný deň';
        } elseif ($days == 1) {
            return 'ostáva 1 deň';
        } elseif ($days >= 2 && $days <= 4) {
            return 'ostávajú ' . $days . ' dni';
        }
        return 'ostáva ' . $days . ' dní';
    }

    /**
     * Returns the Slovak word for days that fits the number of days left ("deň", "dni" or "dní").
     *
     * @return string
     */
    public function getDaysWord(): string
    {
        $days = $this->getDaysLeft();
        if ($days == 1) {
            return 'deň';
        } elseif ($days >= 2 && $days <= 4) {
            return 'dni';
        }
        return 'dní';
    }
}
