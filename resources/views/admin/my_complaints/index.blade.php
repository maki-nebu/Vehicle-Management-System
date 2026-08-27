@extends(Auth::guard('vehicle_manager')->check() ? 'layouts.vehicle_manager' : 'layouts.admin')

@section('title', 'Direct Messages')

@section('content')
    <div class="container-fluid" style="padding-top: 10px;">
        <div class="row clearfix justify-content-center">
            <div class="col-lg-12 col-md-12 col-sm-12">
                
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" style="border-radius: 12px;">
                    <i class="zmdi zmdi-check-circle mr-2"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
                @endif

                <!-- Chat Master Window -->
                <div class="card chat-app-window shadow-lg border-0" style="border-radius: 20px; height: 80vh; display: flex; flex-direction: column; overflow: hidden; background: #fff;">
                    
                    <div class="header">
                        <div class="d-flex align-items-center">
                            <div class="header-icon" style="width: 45px; height: 45px; background: linear-gradient(135deg, #f1c40f 0%, #d4ac0d 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-right: 15px; box-shadow: 0 4px 15px rgba(241, 196, 15, 0.3);">
                                <i class="zmdi zmdi-comments" style="font-size: 24px; color: #1a1a2e;"></i>
                            </div>
                            <div>
                                <h2><strong>Direct</strong> Messages</h2>
                                <small class="text-muted">Submit and view your messages to the System Administrator.</small>
                            </div>
                        </div>
                    </div>

                    <!-- Scrollable Message Feed -->
                    <div class="chat-history p-4" id="chatHistory" style="flex-grow: 1; overflow-y: auto; background: #f0f2f5;">
                         @if($complaints->count() > 0)
                            @foreach($complaints->reverse() as $complaint)
                                
                                <!-- Topic/Date Divider -->
                                <div class="text-center my-4">
                                    <span class="bg-white px-4 py-1 rounded-pill text-muted font-weight-bold shadow-xs border" style="font-size: 11px;">
                                        {{ $complaint->subject }} • {{ $complaint->created_at->format('M d, Y') }}
                                    </span>
                                </div>

                                <!-- User Message -->
                                <div class="message-row sent mb-4">
                                    <div class="bubble user shadow-sm" style="background: #f1c40f; color: #000000; font-weight: 500;">
                                        <div class="msg-text">{{ $complaint->message }}</div>
                                        @if($complaint->attachment)
                                            <div class="attachment-preview mt-2">
                                                <a href="{{ asset('storage/'.$complaint->attachment) }}" target="_blank" class="text-warning small" style="color: var(--secondary-color) !important;"><i class="zmdi zmdi-file-text mr-1"></i> View Attachment</a>
                                            </div>
                                        @endif
                                        <div class="info text-right mt-2">
                                            <span>{{ $complaint->created_at->format('h:i A') }}</span>
                                            <i class="zmdi zmdi-check-all ml-1" style="color: var(--secondary-color);"></i>
                                        </div>
                                    </div>
                                </div>

                                <!-- Admin Replies -->
                                @foreach($complaint->replies as $reply)
                                <div class="message-row received mb-4 pr-5">
                                    <div class="bubble admin shadow-sm">
                                        <small class="d-block font-weight-bold mb-1" style="font-size: 10px; color: var(--secondary-color); text-transform: uppercase;">Super Admin</small>
                                        <div class="msg-text">{{ $reply->message }}</div>
                                        <div class="info mt-2 text-muted">
                                            {{ $reply->created_at->format('h:i A') }}
                                        </div>
                                    </div>
                                </div>
                                @endforeach

                                @if($complaint->status == 'pending' && $complaint->replies->count() == 0)
                                    <div class="message-row received mb-4 pr-5">
                                        <div class="bubble pending text-muted italic small border-0 bg-white shadow-xs p-2 px-3 rounded-pill ml-3">
                                            <i class="zmdi zmdi-time-restore mr-1 text-warning"></i> Waiting for official response...
                                        </div>
                                    </div>
                                @endif

                            @endforeach
                         @else
                            <div class="h-100 d-flex flex-column align-items-center justify-content-center opacity-50">
                                <i class="zmdi zmdi-comments mb-3" style="font-size: 80px; color: #1a1a2e;"></i>
                                <h5 class="m-0">No Conversation History</h5>
                                <p class="small">Start your first direct message below.</p>
                            </div>
                         @endif
                    </div>

                    <!-- Input Area -->
                    <div class="p-4 bg-white border-top shadow-lg">
                        <form action="{{ Auth::guard('vehicle_manager')->check() ? route('vehicle_manager.complaints.store') : route('admin.my_complaints.store') }}" method="POST" id="chatForm" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="subject" value="General Update ({{ date('M d') }})">
                            <input type="hidden" name="priority" value="medium">
                            <input type="file" name="attachment" id="fileInput" class="d-none" onchange="updateFileLabel(this)">

                            <div class="form-group mb-3">
                                <label class="font-weight-bold text-muted small text-uppercase">Type your message</label>
                                <textarea name="message" class="form-control" rows="3" required placeholder="Type your message here..." style="font-size: 14px; background-color: #f8fafc !important; color: #1a1a2e !important; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px;"></textarea>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <button type="button" class="btn btn-outline-secondary btn-round" style="border-radius: 30px; font-weight: 600; font-size: 13px; padding: 10px 20px;" onclick="$('#fileInput').click();">
                                    <i class="zmdi zmdi-attachment-alt mr-1"></i> Attach File
                                </button>
                                
                                <button type="submit" class="btn btn-primary btn-round" style="background: linear-gradient(135deg, #f1c40f 0%, #d4ac0d 100%); color: #1a1a2e; font-weight: 700; border: none; border-radius: 30px; padding: 12px 25px; box-shadow: 0 4px 15px rgba(241, 196, 15, 0.3);">
                                    <i class="zmdi zmdi-mail-send mr-1"></i> SEND MESSAGE
                                </button>
                            </div>
                            
                            <div id="filePreview" class="mt-2 ml-5 small text-muted font-weight-bold" style="display: none;">
                                <i class="zmdi zmdi-file-text mr-1"></i> <span id="fileName"></span>
                                <i class="zmdi zmdi-close-circle ml-2 text-danger pointer" onclick="clearFile()"></i>
                            </div>

                            <!-- Optional Topic Overrider (Accessible via double click or logic if needed, kept hidden for image structure match) -->
                        </form>
                    </div>
                </div>

                <!-- Hidden Export Table -->
                <table id="exportTable" class="d-none js-exportable">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Sender</th>
                            <th>Subject</th>
                            <th>Message</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($complaints as $complaint)
                        <tr>
                            <td>{{ $complaint->created_at->format('Y-m-d H:i') }}</td>
                            <td>{{ auth()->user()->name }}</td>
                            <td>{{ $complaint->subject }}</td>
                            <td>{{ $complaint->message }}</td>
                        </tr>
                        @foreach($complaint->replies as $reply)
                        <tr>
                            <td>{{ $reply->created_at->format('Y-m-d H:i') }}</td>
                            <td>Super Admin</td>
                            <td>RE: {{ $complaint->subject }}</td>
                            <td>{{ $reply->message }}</td>
                        </tr>
                        @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('css')
@include('admin.partials._datatable_export')
<style>
    .export-btn {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        margin-left: 8px;
        color: white;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .btn-copy { background: #606af0; }
    .btn-csv { background: #10b981; }
    .btn-excel { background: #3b82f6; }
    .btn-pdf { background: #fb4d4d; }
    .btn-print { background: #f59e0b; }
    
    .export-btn:hover {
        transform: translateY(-2px);
        filter: brightness(1.1);
    }

    :root {
        --header-color: #1a1a2e;
        --secondary-color: #f1c40f;
    }
    /* Messaging Architecture */
    .chat-app-window {
        max-width: 100%;
        margin: 0 auto;
    }

    .chat-history::-webkit-scrollbar { width: 5px; }
    .chat-history::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }

    .message-row {
        display: flex;
        flex-direction: column;
        width: 100%;
        animation: msgSlide 0.4s ease-out;
    }

    .message-row.sent {
        align-items: flex-end;
    }

    .message-row.received {
        align-items: flex-start;
    }

    .bubble {
        max-width: 80%;
        padding: 16px 22px;
        font-size: 14.5px;
        line-height: 1.6;
        position: relative;
        border-radius: 12px;
    }

    .bubble.user {
        background: #f8f9fa;
        color: #1e293b;
        font-weight: 500;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 8px rgba(0,0,0,0.03);
    }

    .bubble.admin {
        background: #ffffff;
        color: #1e293b;
        border: 1px solid #e2e8f0;
        box-shadow: 0 3px 10px rgba(0,0,0,0.03);
    }

    .bubble .info {
        font-size: 10px;
        opacity: 0.6;
    }

    .hover-warning:hover i { color: #f59e0b !important; }
    
    @keyframes msgSlide {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection

@section('js')
<script>
    $(document).ready(function() {
        var chatHistory = document.getElementById("chatHistory");
        chatHistory.scrollTop = chatHistory.scrollHeight;

        $('textarea').on('input', function () {
            this.style.height = '60px';
            this.style.height = (this.scrollHeight) + 'px';
        });

        $('textarea').keypress(function (e) {
            if(e.which == 13 && !e.shiftKey) {
                $(this).closest('form').submit();
                e.preventDefault();
            }
        });
    });

    function triggerExport(type) {
        var table = $('#exportTable').DataTable();
        switch(type) {
            case 'copy': $('.buttons-copy').click(); break;
            case 'csv': $('.buttons-csv').click(); break;
            case 'excel': $('.buttons-excel').click(); break;
            case 'pdf': $('.buttons-pdf').click(); break;
            case 'print': $('.buttons-print').click(); break;
        }
    }
</script>
@endsection

