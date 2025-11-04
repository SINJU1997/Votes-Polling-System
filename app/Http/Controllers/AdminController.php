<?php

namespace App\Http\Controllers;

use App\Models\Poll;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Response;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class AdminController extends Controller
{
    public function index()
    {
        $polls = Poll::withCount([
            'votes as option1_votes' => function ($query) {
                $query->where('option', 'option1');
            },
            'votes as option2_votes' => function ($query) {
                $query->where('option', 'option2');
            },
            'votes as option3_votes' => function ($query) {
                $query->where('option', 'option3');
            },
            'votes as option4_votes' => function ($query) {
                $query->where('option', 'option4');
            },
        ])
            ->orderBy('expire_date', 'desc')
            ->paginate(10);

        return view('admin.view-polls', compact('polls'));
    }

    public function create()
    {
        return view('admin.add-poll');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'question' => [
                'required',
                'string',
                'max:255',
                'regex:/[A-Za-z]/',
            ],
            'optionOne'   => 'required|string|max:255',
            'optionTwo'   => 'required|string|max:255',
            'optionThree' => 'nullable|string|max:255',
            'optionFour'  => 'nullable|string|max:255',
            'expireDate'  => 'required|date',
        ], [
            'question.required' => 'The question field is required',
            'question.regex'    => 'The question must contain at least one letter and cannot be only numbers or special characters',
            'optionOne.required' => 'Option 1 is required',
            'optionTwo.required' => 'Option 2 is required',
            'expireDate.required' => 'Please select an expiry date',
        ]);

        Poll::create([
            'question'    => $validated['question'],
            'option1'     => $validated['optionOne'],
            'option2'     => $validated['optionTwo'],
            'option3'     => $validated['optionThree'] ?? null,
            'option4'     => $validated['optionFour'] ?? null,
            'expire_date' => $validated['expireDate'],
        ]);

        return redirect()->back()->with('success', 'Poll added successfully!');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'question' => 'required|string|max:255',
            'option1' => 'required|string|max:255',
            'option2' => 'required|string|max:255',
            'option3' => 'nullable|string|max:255',
            'option4' => 'nullable|string|max:255',
            'expire_date' => 'required|date',
        ]);

        $poll = Poll::findOrFail($id);

        $poll->question = $request->question;
        $poll->option1 = $request->option1;
        $poll->option2 = $request->option2;
        $poll->option3 = $request->option3;
        $poll->option4 = $request->option4;
        $poll->expire_date = $request->expire_date;

        $poll->save();

        return redirect()->back()->with('success', 'Poll updated successfully!');
    }


    public function destroy($id)
    {
        $poll = Poll::find($id);
        $poll->delete();

        return redirect('/admin/view-polls')->with('success', 'Poll deleted successfully!');
    }

    public function votes()
    {
        return $this->hasMany(\App\Models\Vote::class, 'poll_id');
    }


    public function downloadCsv(Poll $poll)
    {
        $fileName = 'poll_' . $poll->question . '.csv';

        $votes = $poll->votes()->with('user')->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
        ];

        $columns = ['User Name', 'User Email', 'Option Selected', 'Vote Date'];

        $callback = function () use ($votes, $columns, $poll) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($votes as $vote) {
                $optionText = $poll->{$vote->option};

                fputcsv($file, [
                    $vote->user->name,
                    $vote->user->email,
                    $optionText,
                    $vote->created_at,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }


    public function downloadExcel(Poll $poll)
    {
        $fileName = 'poll_' . $poll->question . '.xlsx';
        $votes = $poll->votes()->with('user')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'User Name');
        $sheet->setCellValue('B1', 'User Email');
        $sheet->setCellValue('C1', 'Option Selected');
        $sheet->setCellValue('D1', 'Vote Date');

        $row = 2;
        foreach ($votes as $vote) {
            $optionText = $poll->{$vote->option} ?? $vote->option;
            $sheet->setCellValue('A' . $row, $vote->user->name);
            $sheet->setCellValue('B' . $row, $vote->user->email);
            $sheet->setCellValue('C' . $row, $optionText);
            $sheet->setCellValue('D' . $row, $vote->created_at);
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        $tempFile = tempnam(sys_get_temp_dir(), 'poll_');
        $writer->save($tempFile);

        return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
    }

    public function users()
    {
        $users = User::where('role', 'voter')
            ->withCount('votes') 
            ->paginate(10);

        $totalPolls = Poll::count(); 

        return view('admin.users', compact('users', 'totalPolls'));
    }
}
