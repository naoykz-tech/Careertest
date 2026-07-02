import { BrowserRouter, Route, Routes } from 'react-router-dom';
import { QuestionPage } from './pages/QuestionPage';
import { ResultPage } from './pages/ResultPage';
import { StartPage } from './pages/StartPage';
import './App.css';

function App() {
  return (
    <BrowserRouter>
      <main className="app">
        <div className="card">
          <Routes>
            <Route path="/" element={<StartPage />} />
            <Route path="/quiz" element={<QuestionPage />} />
            <Route path="/result" element={<ResultPage />} />
          </Routes>
        </div>
      </main>
    </BrowserRouter>
  );
}

export default App;
