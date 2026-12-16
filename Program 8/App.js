<!--Develop React application to:  
 a) Display issue details in a tabular format and     allow the user to 
add new issues through a form. Use React Components to manage 
list of issues.  
 b) Simulate an Issue Tracker system. The application should display 
issue details in a table and demonstrate data loading asynchronously 
using the component lifecycle methods.  -->

import React, { Component } from "react";
import "./App.css";

class App extends Component {
  constructor(props) {
    super(props);

    this.state = {
      issues: [],
      loading: true,
      title: "",
      description: "",
      status: "Open"
    };
  }

  componentDidMount() {
    setTimeout(() => {
      const data = [
        {
          id: 1,
          title: "Login Problem",
          description: "Unable to login",
          status: "Open",
          priority: "High"
        },
        {
          id: 2,
          title: "Page Not Loading",
          description: "Page is not loading",
          status: "Pending",
          priority: "Medium"
        },
        {
          id: 3,
          title: "Database Error",
          description: "Database connection failed",
          status: "Closed",
          priority: "Low"
        }
      ];

      this.setState({
        issues: data,
        loading: false
      });
    }, 2000);
  }

  addIssue = (e) => {
    e.preventDefault();

    if (this.state.title === "" ||
        this.state.description === "") {
      alert("Please fill all fields");
      return;
    }

    const newIssue = {
      id: this.state.issues.length + 1,
      title: this.state.title,
      description: this.state.description,
      status: this.state.status,
      priority: "Medium"
    };

    this.setState({
      issues: [...this.state.issues, newIssue],
      title: "",
      description: "",
      status: "Open"
    });
  };

  render() {
    return (
      <div className="App">
        <h2>Issue Tracker System</h2>

        <div className="form-box">
          <h3>Add New Issue</h3>

          <form onSubmit={this.addIssue}>
            <input
              type="text"
              placeholder="Issue Title"
              value={this.state.title}
              onChange={(e) =>
                this.setState({ title: e.target.value })
              }
            />

            <input
              type="text"
              placeholder="Description"
              value={this.state.description}
              onChange={(e) =>
                this.setState({ description: e.target.value })
              }
            />

            <select
              value={this.state.status}
              onChange={(e) =>
                this.setState({ status: e.target.value })
              }
            >
              <option>Open</option>
              <option>Pending</option>
              <option>Closed</option>
            </select>

            <button type="submit">Add Issue</button>
          </form>
        </div>

        <h3>Issue Details</h3>

        {this.state.loading ? (
          <h3 className="loading">Loading Issues...</h3>
        ) : (
          <table>
            <thead>
              <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>Status</th>
                <th>Priority</th>
              </tr>
            </thead>

            <tbody>
              {this.state.issues.map((issue) => (
                <tr key={issue.id}>
                  <td>{issue.id}</td>
                  <td>{issue.title}</td>
                  <td>{issue.description}</td>
                  <td>{issue.status}</td>
                  <td>{issue.priority}</td>
                </tr>
              ))}
            </tbody>
          </table>
        )}
      </div>
    );
  }
}

export default App;