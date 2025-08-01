import React, { useState, useEffect } from 'react';
import ReactDOM from 'react-dom/client';
import axios from 'axios';

const App = () => {
  const [people, setPeople] = useState([]);

  const fetchData = () => {
    axios.get('/api/name')
      .then(res => {
        console.log('Data from API:', res.data);
        setPeople(res.data);
      })
      .catch(err => console.error('Error:', err));
  };

  useEffect(() => {
    fetchData();
    const interval = setInterval(fetchData, 2000);
    return () => clearInterval(interval);
  }, []);

  return (
    <div>
      <h3 className="text-lg font-medium mb-2">People List ({people.length})</h3>
      {people.length === 0 ? (
        <p className="text-gray-500">No data found. Check console for errors.</p>
      ) : (
        <table className="w-full border">
          <thead>
            <tr>
              <th className="border p-2">ID</th>
              <th className="border p-2">First Name</th>
              <th className="border p-2">Last Name</th>
            </tr>
          </thead>
          <tbody>
            {people.map(p => (
              <tr key={p.id}>
                <td className="border p-2">{p.id}</td>
                <td className="border p-2">{p.first_name}</td>
                <td className="border p-2">{p.last_name}</td>
              </tr>
            ))}
          </tbody>
        </table>
      )}
    </div>
  );
};

ReactDOM.createRoot(document.getElementById('root')).render(<App />);