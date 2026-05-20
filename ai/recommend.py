from flask import Flask, request, jsonify
import pandas as pd
from sklearn.neighbors import KNeighborsClassifier
from sklearn.preprocessing import LabelEncoder

app = Flask(__name__)

# Load dataset
data = pd.read_csv("cars_dataset.csv")

# Encode categorical values
car_type_encoder = LabelEncoder()
fuel_encoder = LabelEncoder()
car_name_encoder = LabelEncoder()

data['car_type'] = car_type_encoder.fit_transform(data['car_type'])
data['fuel'] = fuel_encoder.fit_transform(data['fuel'])
data['car_name_encoded'] = car_name_encoder.fit_transform(data['car_name'])

# Features and target
X = data[['budget', 'car_type', 'fuel']]
y = data['car_name_encoded']

# Train model
model = KNeighborsClassifier(n_neighbors=1)
model.fit(X, y)

@app.route('/recommend', methods=['GET'])
def recommend():
    budget = int(request.args.get('budget'))
    car_type = request.args.get('type')
    fuel = request.args.get('fuel')

    # Encode input
    car_type_encoded = car_type_encoder.transform([car_type])[0]
    fuel_encoded = fuel_encoder.transform([fuel])[0]

    prediction = model.predict([[budget, car_type_encoded, fuel_encoded]])
    car_name = car_name_encoder.inverse_transform(prediction)[0]

    return jsonify({"recommended_car": car_name})

if __name__ == '__main__':
    app.run(debug=True)