#include <stdio.h>
#include <conio.h>
#include <math.h>

// Define the function to integrate: f(x) = 1 / (1 + x^4)
float f(float x) {
    return 1.0 / (1.0 + pow(x, 4));
}

int main() {
    int i, n;
    float a, b, h, x, sum, integral;

    printf("Enter lower limit: ");
    scanf("%f", &a);

    printf("Enter upper limit: ");
    scanf("%f", &b);

    printf("Enter number of subintervals: ");
    scanf("%d", &n);

    // Simpson's 3/8 rule requires the number of intervals to be a multiple of 3
    if (n % 3 != 0) {
        printf("Number of subintervals must be a multiple of 3.\n");
        return 0;
    }

    // Step size
    h = (b - a) / n;

    // Initial sum with boundary values
    sum = f(a) + f(b);

    // Loop through internal points
    for (i = 1; i < n; i++) {
        x = a + i * h;
        
        // If index is a multiple of 3, multiply by 2; otherwise, multiply by 3
        if (i % 3 == 0) {
            sum = sum + 2 * f(x);
        } else {
            sum = sum + 3 * f(x);
        }
    }

    // Final formula for Simpson's 3/8 Rule
    integral = (3 * h / 8) * sum;

    printf("Value of integration = %f\n", integral);

    return 0;
}

