<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Skill;
use App\Models\SkillRequest;
use App\Models\User;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class ExportController extends Controller
{
    /** Show the export page */
    public function index()
    {
        return view('admin.export');
    }

    /** Handle download */
    public function download(Request $request)
    {
        $request->validate([
            'sections'  => 'required|array|min:1',
            'sections.*'=> 'in:users,skills,requests,certificates,conversations,admins',
            'date_from' => 'nullable|date',
            'date_to'   => 'nullable|date|after_or_equal:date_from',
            'search'    => 'nullable|string|max:200',
        ]);

        $sections  = $request->input('sections', []);
        $dateFrom  = $request->input('date_from');
        $dateTo    = $request->input('date_to');
        $search    = $request->input('search');

        $spreadsheet = new Spreadsheet();
        $spreadsheet->getProperties()
            ->setTitle('SkillSwap Export')
            ->setCreator('SkillSwap Admin');

        foreach ($sections as $index => $section) {
            // Reuse the default sheet (index 0) for the first section,
            // then append a brand-new sheet for every subsequent one.
            if ($index === 0) {
                $sheet = $spreadsheet->getActiveSheet();
            } else {
                $sheet = $spreadsheet->createSheet();
                $spreadsheet->setActiveSheetIndex(
                    $spreadsheet->getIndex($sheet)
                );
            }

            match ($section) {
                'users'         => $this->writeUsers($sheet, $dateFrom, $dateTo, $search),
                'skills'        => $this->writeSkills($sheet, $dateFrom, $dateTo, $search),
                'requests'      => $this->writeRequests($sheet, $dateFrom, $dateTo, $search),
                'certificates'  => $this->writeCertificates($sheet, $dateFrom, $dateTo, $search),
                'conversations' => $this->writeConversations($sheet, $dateFrom, $dateTo, $search),
                'admins'        => $this->writeAdmins($sheet, $dateFrom, $dateTo, $search),
            };
        }

        // Always open on the first sheet when the file is opened
        $spreadsheet->setActiveSheetIndex(0);

        $filename = 'skillswap_export_' . now()->format('Y-m-d_His') . '.xlsx';

        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control'       => 'max-age=0',
        ]);
    }

    /* ─────────────────────────── Helpers ─────────────────────────── */

    /** Apply header row style */
    private function styleHeader($sheet, string $range, string $bgColor = '7C3AED'): void
    {
        $sheet->getStyle($range)->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bgColor]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '5B21B6']]],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(22);
    }

    /** Auto-size all used columns */
    private function autoSize($sheet): void
    {
        foreach ($sheet->getColumnIterator() as $col) {
            $sheet->getColumnDimension($col->getColumnIndex())->setAutoSize(true);
        }
    }

    /** Base date/search query builder for Users */
    private function userQuery(?string $from, ?string $to, ?string $search, ?string $role = null)
    {
        $q = User::query();
        if ($role) $q->where('role', $role);
        if ($from) $q->whereDate('created_at', '>=', $from);
        if ($to)   $q->whereDate('created_at', '<=', $to);
        if ($search) {
            $s = "%{$search}%";
            $q->where(fn($x) => $x->where('name', 'like', $s)->orWhere('email', 'like', $s));
        }
        return $q;
    }

    /* ───────────── Sheet Writers ───────────── */

    private function writeUsers($sheet, $from, $to, $search): void
    {
        $sheet->setTitle('Users');
        $headers = ['#', 'Name', 'Email', 'Role', 'Status', 'Email Verified', 'Registered'];
        $sheet->fromArray($headers, '', 'A1');
        $this->styleHeader($sheet, 'A1:G1', '3B82F6');

        $users = $this->userQuery($from, $to, $search)->orderBy('created_at', 'desc')->get();
        $row = 2;
        foreach ($users as $i => $u) {
            $sheet->fromArray([
                $i + 1,
                $u->name,
                $u->email,
                ucfirst($u->role),
                $u->is_blocked ? 'Blocked' : 'Active',
                $u->email_verified_at ? 'Yes' : 'No',
                $u->created_at?->format('Y-m-d H:i'),
            ], '', "A{$row}");
            $row++;
        }
        $this->autoSize($sheet);
    }

    private function writeSkills($sheet, $from, $to, $search): void
    {
        $sheet->setTitle('Skills');
        $headers = ['#', 'Skill Name', 'Category', 'Owner Name', 'Owner Email', 'Added On'];
        $sheet->fromArray($headers, '', 'A1');
        $this->styleHeader($sheet, 'A1:F1', '10B981');

        $q = Skill::with('user');
        if ($from)   $q->whereDate('created_at', '>=', $from);
        if ($to)     $q->whereDate('created_at', '<=', $to);
        if ($search) {
            $s = "%{$search}%";
            $q->where(fn($x) => $x->where('name', 'like', $s)
                ->orWhere('category', 'like', $s)
                ->orWhereHas('user', fn($u) => $u->where('name', 'like', $s)->orWhere('email', 'like', $s)));
        }

        $row = 2;
        foreach ($q->orderBy('created_at', 'desc')->get() as $i => $skill) {
            $sheet->fromArray([
                $i + 1,
                $skill->name,
                $skill->category ?? '—',
                $skill->user?->name ?? '—',
                $skill->user?->email ?? '—',
                $skill->created_at?->format('Y-m-d H:i'),
            ], '', "A{$row}");
            $row++;
        }
        $this->autoSize($sheet);
    }

    private function writeRequests($sheet, $from, $to, $search): void
    {
        $sheet->setTitle('Requests');
        $headers = ['#', 'Sender', 'Sender Email', 'Receiver', 'Receiver Email', 'Skill', 'Status', 'Date'];
        $sheet->fromArray($headers, '', 'A1');
        $this->styleHeader($sheet, 'A1:H1', 'F59E0B');

        $q = SkillRequest::with(['sender', 'receiver', 'skill']);
        if ($from)   $q->whereDate('created_at', '>=', $from);
        if ($to)     $q->whereDate('created_at', '<=', $to);
        if ($search) {
            $s = "%{$search}%";
            $q->where(fn($x) => $x
                ->whereHas('sender',   fn($u) => $u->where('name', 'like', $s)->orWhere('email', 'like', $s))
                ->orWhereHas('receiver', fn($u) => $u->where('name', 'like', $s)->orWhere('email', 'like', $s))
                ->orWhereHas('skill',  fn($sk) => $sk->where('name', 'like', $s))
                ->orWhere('status', 'like', $s));
        }

        $row = 2;
        foreach ($q->orderBy('created_at', 'desc')->get() as $i => $req) {
            $sheet->fromArray([
                $i + 1,
                $req->sender?->name   ?? '—',
                $req->sender?->email  ?? '—',
                $req->receiver?->name  ?? '—',
                $req->receiver?->email ?? '—',
                $req->skill?->name     ?? '—',
                ucfirst($req->status),
                $req->created_at?->format('Y-m-d H:i'),
            ], '', "A{$row}");
            $row++;
        }
        $this->autoSize($sheet);
    }

    private function writeCertificates($sheet, $from, $to, $search): void
    {
        $sheet->setTitle('Certificates');
        $headers = ['#', 'User Name', 'User Email', 'Skill Swapped', 'Issued On'];
        $sheet->fromArray($headers, '', 'A1');
        $this->styleHeader($sheet, 'A1:E1', 'EC4899');

        // Certificates are accepted requests (completed swaps)
        $q = SkillRequest::with(['sender', 'skill'])->where('status', 'accepted');
        if ($from)   $q->whereDate('updated_at', '>=', $from);
        if ($to)     $q->whereDate('updated_at', '<=', $to);
        if ($search) {
            $s = "%{$search}%";
            $q->where(fn($x) => $x
                ->whereHas('sender', fn($u) => $u->where('name', 'like', $s)->orWhere('email', 'like', $s))
                ->orWhereHas('skill', fn($sk) => $sk->where('name', 'like', $s)));
        }

        $row = 2;
        foreach ($q->orderBy('updated_at', 'desc')->get() as $i => $req) {
            $sheet->fromArray([
                $i + 1,
                $req->sender?->name  ?? '—',
                $req->sender?->email ?? '—',
                $req->skill?->name   ?? '—',
                $req->updated_at?->format('Y-m-d H:i'),
            ], '', "A{$row}");
            $row++;
        }
        $this->autoSize($sheet);
    }

    private function writeConversations($sheet, $from, $to, $search): void
    {
        $sheet->setTitle('Conversations');
        $headers = ['#', 'User One', 'User Two', 'Total Messages', 'Started On', 'Last Active'];
        $sheet->fromArray($headers, '', 'A1');
        $this->styleHeader($sheet, 'A1:F1', '06B6D4');

        $q = Conversation::with(['userOne', 'userTwo', 'messages']);
        if ($from) $q->whereDate('created_at', '>=', $from);
        if ($to)   $q->whereDate('created_at', '<=', $to);
        if ($search) {
            $s = "%{$search}%";
            $q->where(fn($x) => $x
                ->whereHas('userOne', fn($u) => $u->where('name', 'like', $s)->orWhere('email', 'like', $s))
                ->orWhereHas('userTwo', fn($u) => $u->where('name', 'like', $s)->orWhere('email', 'like', $s)));
        }

        $row = 2;
        foreach ($q->orderBy('updated_at', 'desc')->get() as $i => $conv) {
            $sheet->fromArray([
                $i + 1,
                $conv->userOne?->name ?? '—',
                $conv->userTwo?->name ?? '—',
                $conv->messages?->count() ?? 0,
                $conv->created_at?->format('Y-m-d H:i'),
                $conv->updated_at?->format('Y-m-d H:i'),
            ], '', "A{$row}");
            $row++;
        }
        $this->autoSize($sheet);
    }

    private function writeAdmins($sheet, $from, $to, $search): void
    {
        $sheet->setTitle('Admins');
        $headers = ['#', 'Name', 'Email', 'Status', 'Joined'];
        $sheet->fromArray($headers, '', 'A1');
        $this->styleHeader($sheet, 'A1:E1', '7C3AED');

        $admins = $this->userQuery($from, $to, $search, 'admin')
            ->orderBy('created_at', 'desc')->get();

        $row = 2;
        foreach ($admins as $i => $a) {
            $sheet->fromArray([
                $i + 1,
                $a->name,
                $a->email,
                $a->is_blocked ? 'Blocked' : 'Active',
                $a->created_at?->format('Y-m-d H:i'),
            ], '', "A{$row}");
            $row++;
        }
        $this->autoSize($sheet);
    }
}