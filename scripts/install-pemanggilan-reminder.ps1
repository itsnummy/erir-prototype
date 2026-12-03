$ErrorActionPreference = 'Stop'
$phpWindowless = 'C:\xampp\php\php-win.exe'
$reminderScript = Join-Path $PSScriptRoot 'pemanggilan-reminder.php'
if (!(Test-Path -LiteralPath $phpWindowless)) {
    throw 'php-win.exe tidak ditemukan pada C:\xampp\php.'
}
$taskAction = '"' + $phpWindowless + '" "' + $reminderScript + '"'
# Satu tugas per checkout; menjalankan ulang installer memperbarui jadwal yang sama.
$taskName = 'ERIR-Pemanggilan-Reminder'
& schtasks.exe /Create /F /TN $taskName /SC MINUTE /MO 5 /ST 00:00 /TR $taskAction
if ($LASTEXITCODE -ne 0) {
    throw (
        'Task Scheduler belum berhasil dipasang. ' +
        'Jalankan installer dengan akun Windows yang dapat membuat tugas terjadwal.'
    )
}
$taskSettings = @{
    StartWhenAvailable = $true
    AllowStartIfOnBatteries = $true
    DontStopIfGoingOnBatteries = $true
    ExecutionTimeLimit = New-TimeSpan -Minutes 10
    MultipleInstances = 'IgnoreNew'
}
$settings = New-ScheduledTaskSettingsSet @taskSettings
Set-ScheduledTask -TaskName $taskName -Settings $settings | Out-Null
& schtasks.exe /Query /TN $taskName /FO LIST
