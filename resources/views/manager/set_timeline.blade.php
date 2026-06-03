<div class="modal fade" id="timelineModal{{ $event->id }}" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-clock mr-2"></i> Event Timeline: {{ $event->user->name ?? 'Client' }}
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>

            <form action="{{ route('manager.save_timeline', $event->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info border-0 mb-4">
                        <div class="row">
                            <div class="col-6">
                                <small class="text-uppercase font-weight-bold">Requested Slot</small>
                                <p class="mb-0 text-dark">{{ $event->time_slot ?? $event->event_time_slot ?? 'Evening' }}</p>
                            </div>
                            <div class="col-6 text-right">
                                <small class="text-uppercase font-weight-bold">Guest Count</small>
                                <p class="mb-0 text-dark">{{ $event->guest_count ?? 'N/A' }} Pax</p>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Decor Setup Start</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-paint-roller"></i></span>
                            </div>
                            <input type="time" name="decor_setup_time" class="form-control" value="{{ $event->decor_setup_time }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Catering/Buffet Ready</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-utensils"></i></span>
                            </div>
                            <input type="time" name="catering_start_time" class="form-control" value="{{ $event->catering_start_time }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-dark">DJ / Entertainment Start</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-music"></i></span>
                            </div>
                            <input type="time" name="dj_start_time" class="form-control" value="{{ $event->dj_start_time }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Manager's Internal Notes</label>
                        <textarea name="planning_notes" class="form-control" rows="3" placeholder="Add specific requirements or staff instructions...">{{ $event->planning_notes }}</textarea>
                    </div>
                </div>

                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-save mr-1"></i> Save Planning
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>