<?php
$e = static fn ($v): string => htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8');
$dayNames = $dayNames ?? [2=>'Thứ 2',3=>'Thứ 3',4=>'Thứ 4',5=>'Thứ 5',6=>'Thứ 6',7=>'Thứ 7',8=>'Chủ nhật'];
$schedules = is_array($schedules ?? null) ? $schedules : [];
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
  <div><div class="student-eyebrow mb-2">Không gian học tập</div><h1 class="h3 student-title mb-1">Thời khóa biểu</h1><p class="student-subtitle mb-0">Theo dõi lịch học các lớp bạn đang tham gia tại THỦ KHOA.</p></div>
  <span class="badge rounded-pill px-3 py-2 text-bg-primary"><?= count($schedules) ?> buổi học/tuần</span>
</div>
<div class="student-hero mb-3"><div class="student-eyebrow" style="color:#c4d4bd">YOUR LEARNING JOURNEY</div><h2 class="h4 fw-bold mt-2 mb-2 text-white">Học đều đặn, tiến bộ mỗi ngày.</h2><p class="mb-0" style="color:#e1e9df">Kiểm tra lịch học để chủ động sắp xếp thời gian và chuẩn bị bài tốt hơn.</p></div>
<div class="card-clean p-3">
  <div class="d-flex align-items-center gap-2 mb-3"><span class="student-stat-icon">▦</span><h2 class="h5 student-section-title mb-0">Lịch học của bạn</h2></div>
  <?php if (empty($schedules)): ?><div class="empty-state"><div class="fs-2 mb-2">☼</div><div class="fw-semibold mb-1">Chưa có thời khóa biểu</div><p class="small mb-0">Vui lòng liên hệ trung tâm để kiểm tra tình trạng xếp lớp.</p></div>
  <?php else: ?><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Ngày học</th><th>Thời gian</th><th>Lớp</th><th>Khóa học</th><th>Giáo viên</th><th>Phòng</th></tr></thead><tbody>
  <?php foreach ($schedules as $row): $day=(int)($row['day_of_week']??0); ?><tr><td><span class="badge rounded-pill text-bg-primary px-3 py-2"><?= $e($dayNames[$day]??('Thứ '.$day)) ?></span></td><td class="fw-semibold"><?= $e(substr((string)($row['start_time']??''),0,5)) ?> – <?= $e(substr((string)($row['end_time']??''),0,5)) ?></td><td class="fw-semibold"><?= $e($row['class_name']??'') ?></td><td><?= $e($row['course_name']??'Đang cập nhật') ?></td><td><?= $e($row['teacher_name']??'Đang cập nhật') ?></td><td><?= $e($row['room']??'Chưa xếp') ?></td></tr><?php endforeach; ?>
  </tbody></table></div><?php endif; ?>
</div>
