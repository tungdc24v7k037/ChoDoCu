<?php

namespace App\Notifications;

use App\Models\Report;
use Illuminate\Notifications\Notification;

class ReportResultNotification extends Notification
{
    public function __construct(
        public Report $report
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $resolved = $this->report->status === 'resolved';

        $name = $this->report->listing?->title
            ?? 'Tin đăng';

        return [
            'kind' => 'report',
            'report_id' => $this->report->id,
            'status' => 'report_' . $this->report->status,

            'title' => $resolved
                ? 'Báo cáo đã được xử lý'
                : 'Báo cáo không được chấp nhận',

            'message' => $resolved
                ? "Báo cáo về tin \"$name\" đã được Admin xử lý."
                : "Báo cáo về tin \"$name\" chưa đủ căn cứ xử lý.",

            'reason' => $this->report->admin_note,
        ];
    }
}