<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bubble Sheet</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 30px;
        }

        h1 { text-align: center; margin-bottom: 10px; }
        h3 { text-align: center; margin: 15px 0; }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .student-info { font-size: 12px; flex: 1; }
        .qr { text-align: right; margin-top: -100px }
        .qr img { width: 90px; }

        /* 4-column layout */
        .bubbles {
            width: 100%;
            margin-top: 10px;
        }
        .col {
            width: 24%;       /* 4 columns */
            float: left;
            margin-right: 1%;
        }
        .col:last-child { margin-right: 0; }

        .question { margin: 4px 0; white-space: nowrap; }
        .qnum {
            display: inline-block;
            width: 22px;
            font-weight: bold;
        }
        .options { display: inline-block; }

        /* Bubble style */
        .bubble {
            display: inline-block;
            text-align: center;
            line-height: 16px;
            width: 16px;
            height: 16px;
            margin-right: 2px;
            border: 1px solid #000;
            border-radius: 50%;
            font-size: 9px;
            font-weight: bold;
        }

        /* Clear floats after columns */
        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }

        /* Footer */
        .footer {
            margin-top: 40px;
        }
        .bubbles {
            border: 2px solid #000;   /* Black square border */
            padding: 15px;            /* Space inside border */
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <h1>College Exam Answer Sheet</h1>

    <!-- Header -->
    <div class="header">
        <div class="student-info">
            <strong>Name:</strong> {{ $student->user->last_name }}, {{ $student->user->first_name }} {{ $student->user->middle_name ?? '' }}<br>
            <strong>Student No:</strong> {{ $student->student_number }}<br>
            <strong>Exam Type:</strong> {{ $student->exam_type }}<br>
            <strong>Program:</strong> {{ $student->program ?? 'N/A' }}<br></div>
        <div class="qr">
            <img src="data:image/png;base64,{{ $qrCode }}" alt="QR Code">
        </div>
    </div>

    <!-- Bubble Section -->
    <h3>Answer Sheet</h3>
    <div class="bubbles clearfix">
        <div class="col">
            @for ($i = 1; $i <= 25; $i++)
                <div class="question">
                    <div class="qnum">{{ $i }}.</div>
                    <div class="options">
                        <div class="bubble">A</div>
                        <div class="bubble">B</div>
                        <div class="bubble">C</div>
                        <div class="bubble">D</div>
                        <div class="bubble">E</div>
                    </div>
                </div>
            @endfor
        </div>
        <div class="col">
            @for ($i = 26; $i <= 50; $i++)
                <div class="question">
                    <div class="qnum">{{ $i }}.</div>
                    <div class="options">
                        <div class="bubble">A</div>
                        <div class="bubble">B</div>
                        <div class="bubble">C</div>
                        <div class="bubble">D</div>
                        <div class="bubble">E</div>
                    </div>
                </div>
            @endfor
        </div>
        <div class="col">
            @for ($i = 51; $i <= 75; $i++)
                <div class="question">
                    <div class="qnum">{{ $i }}.</div>
                    <div class="options">
                        <div class="bubble">A</div>
                        <div class="bubble">B</div>
                        <div class="bubble">C</div>
                        <div class="bubble">D</div>
                        <div class="bubble">E</div>
                    </div>
                </div>
            @endfor
        </div>
        <div class="col">
            @for ($i = 76; $i <= 100; $i++)
                <div class="question">
                    <div class="qnum">{{ $i }}.</div>
                    <div class="options">
                        <div class="bubble">A</div>
                        <div class="bubble">B</div>
                        <div class="bubble">C</div>
                        <div class="bubble">D</div>
                        <div class="bubble">E</div>
                    </div>
                </div>
            @endfor
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Examinee's Signature: ______________________________ Date: ________________</p>
        <p style="text-align:start; padding-left: 130px;">Signature over Printed Name</p>
    </div>
</body>
</html>
