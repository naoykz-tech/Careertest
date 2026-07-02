interface ProgressBarProps {
  current: number; // 現在の問番号（1始まり）
  total: number;
}

export function ProgressBar({ current, total }: ProgressBarProps) {
  const percent = Math.round((current / total) * 100);

  return (
    <div className="progress">
      <div className="progress__label">
        質問 {current} / {total}
      </div>
      <div className="progress__track">
        <div className="progress__fill" style={{ width: `${percent}%` }} />
      </div>
    </div>
  );
}
