import { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { fetchQuestions, postDiagnose } from '../api/client';
import { ProgressBar } from '../components/ProgressBar';
import { QuestionCard } from '../components/QuestionCard';
import type { Question } from '../types';

export function QuestionPage() {
  const navigate = useNavigate();
  const [questions, setQuestions] = useState<Question[]>([]);
  const [answers, setAnswers] = useState<Record<number, number>>({}); // questionId -> choiceId
  const [currentIndex, setCurrentIndex] = useState(0);
  const [loading, setLoading] = useState(true);
  const [submitting, setSubmitting] = useState(false);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    fetchQuestions()
      .then(setQuestions)
      .catch((e: Error) => setError(e.message))
      .finally(() => setLoading(false));
  }, []);

  if (loading) {
    return <p className="status">読み込み中...</p>;
  }

  if (error) {
    return (
      <div className="status">
        <p>エラーが発生しました: {error}</p>
        <button type="button" className="button" onClick={() => navigate('/')}>
          最初に戻る
        </button>
      </div>
    );
  }

  const question = questions[currentIndex];
  const isLast = currentIndex === questions.length - 1;
  const selectedChoiceId = answers[question.id] ?? null;

  const handleSelect = (choiceId: number) => {
    setAnswers((prev) => ({ ...prev, [question.id]: choiceId }));
  };

  const handleNext = async () => {
    if (selectedChoiceId === null) return;

    if (!isLast) {
      setCurrentIndex((i) => i + 1);
      return;
    }

    // 最終問題：全回答を送信して結果へ
    setSubmitting(true);
    setError(null);
    try {
      const choiceIds = questions.map((q) => answers[q.id]);
      const result = await postDiagnose(choiceIds);
      navigate('/result', { state: result });
    } catch (e) {
      setError((e as Error).message);
      setSubmitting(false);
    }
  };

  const handleBack = () => {
    if (currentIndex > 0) setCurrentIndex((i) => i - 1);
  };

  return (
    <div className="quiz">
      <ProgressBar current={currentIndex + 1} total={questions.length} />
      <QuestionCard question={question} selectedChoiceId={selectedChoiceId} onSelect={handleSelect} />
      <div className="quiz__actions">
        <button
          type="button"
          className="button"
          onClick={handleBack}
          disabled={currentIndex === 0 || submitting}
        >
          戻る
        </button>
        <button
          type="button"
          className="button button--primary"
          onClick={handleNext}
          disabled={selectedChoiceId === null || submitting}
        >
          {submitting ? '診断中...' : isLast ? '結果を見る' : '次へ'}
        </button>
      </div>
    </div>
  );
}
