import { useEffect, useState } from 'react';
import { createNews, fetchNews } from '../api/newsApi';

const initialForm = {
  Title: '',
  Content: '',
  DepartmentID: '',
  ProfessionID: '',
  NewsTypeID: '',
  CreatedBy: '',
  Image: '',
  Status: 1,
};

export default function NewsManager() {
  const [items, setItems] = useState([]);
  const [form, setForm] = useState(initialForm);
  const [error, setError] = useState('');

  useEffect(() => {
    fetchNews().then(setItems).catch((err) => setError(err.message));
  }, []);

  const onChange = (event) => {
    const { name, value } = event.target;
    setForm((current) => ({ ...current, [name]: value }));
  };

  const onSubmit = async (event) => {
    event.preventDefault();
    setError('');

    try {
      const payload = {
        ...form,
        DepartmentID: Number(form.DepartmentID),
        ProfessionID: form.ProfessionID ? Number(form.ProfessionID) : null,
        NewsTypeID: Number(form.NewsTypeID),
        CreatedBy: Number(form.CreatedBy),
        Status: Number(form.Status),
      };

      const created = await createNews(payload);
      setItems((current) => [created, ...current]);
      setForm(initialForm);
    } catch (err) {
      setError(err.message);
    }
  };

  return (
    <section>
      <h2>News manager</h2>
      <form onSubmit={onSubmit}>
        <input name="Title" placeholder="Title" value={form.Title} onChange={onChange} required />
        <textarea name="Content" placeholder="Content" value={form.Content} onChange={onChange} required />
        <input name="DepartmentID" type="number" placeholder="Department ID" value={form.DepartmentID} onChange={onChange} required />
        <input name="ProfessionID" type="number" placeholder="Profession ID (optional)" value={form.ProfessionID} onChange={onChange} />
        <input name="NewsTypeID" type="number" placeholder="NewsType ID" value={form.NewsTypeID} onChange={onChange} required />
        <input name="CreatedBy" type="number" placeholder="CreatedBy UserID" value={form.CreatedBy} onChange={onChange} required />
        <input name="Image" placeholder="Image URL" value={form.Image} onChange={onChange} />
        <button type="submit">Create news</button>
      </form>

      {error && <p style={{ color: 'crimson' }}>{error}</p>}

      <ul>
        {items.map((news) => (
          <li key={news.NewsID}>
            <strong>{news.Title}</strong>
            <p>{news.Content}</p>
          </li>
        ))}
      </ul>
    </section>
  );
}
